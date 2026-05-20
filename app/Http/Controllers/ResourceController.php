<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function create()
    {
        if (! auth()->user()->canPublishResources()) {
            $user = auth()->user();
            $message = '';

            if (!$user->specialite) {
                $message = 'Vous devez d abord ajouter une specialite pour pouvoir publier du contenu. Veuillez completer votre profil.';
            } elseif ($user->isEnseignant() && !$user->hasSpecialiteReference()) {
                $message = 'Votre specialite personnalisee ne fait pas partie de la liste autorisee pour la publication. Vous conservez l acces au catalogue, a la recherche et au telechargement.';
            }

            $redirectRoute = $user->isEnseignant() ? 'enseignant.dashboard' : 'etudiant.dashboard';

            return redirect()->route($redirectRoute)
                ->withErrors([
                    'access' => $message,
                ]);
        }

        $specialites = collect(User::SPECIALITES_REFERENCE)
            ->when(
                auth()->user()->specialite && ! in_array(mb_strtoupper((string) auth()->user()->specialite), User::SPECIALITES_REFERENCE, true),
                fn ($collection) => $collection->push(auth()->user()->specialite)
            )
            ->unique()
            ->values();

        $hasResourceMetadata = Schema::hasColumns('resources', ['specialite', 'niveau']);

        return view('resources.create', [
            'specialites' => $specialites,
            'niveaux' => ['L1', 'L2', 'L3', 'M1', 'M2'],
            'types' => ['cours', 'td', 'tp', 'examen', 'article', 'livre', 'correction'],
            'hasResourceMetadata' => $hasResourceMetadata,
        ]);
    }

    public function index(Request $request)
    {
        $query = Resource::with(['auteur', 'module'])->publie();

        if ($request->filled('module')) {
            $query->where('module_id', $request->module);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if (Schema::hasColumn('resources', 'niveau') && $request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if (Schema::hasColumn('resources', 'specialite') && $request->filled('specialite')) {
            $query->where('specialite', $request->specialite);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('titre', 'like', '%'.$request->q.'%')
                    ->orWhere('description', 'like', '%'.$request->q.'%')
                    ->orWhereJsonContains('tags', $request->q);
            });
        }

        $resources = $query->latest()->paginate(12);
        $modules = Module::all();
        $specialites = Schema::hasColumn('resources', 'specialite')
            ? Resource::query()
                ->select('specialite')
                ->whereNotNull('specialite')
                ->distinct()
                ->orderBy('specialite')
                ->pluck('specialite')
            : collect();

        return view('resources.index', compact('resources', 'modules', 'specialites'));
    }

    public function show(Resource $resource)
    {
        if ($resource->statut !== 'publie' && ! auth()->user()?->can('view', $resource)) {
            abort(403);
        }

        return view('resources.show', compact('resource'));
    }

    public function store(Request $request)
    {
        if (! auth()->user()->canPublishResources()) {
            $user = auth()->user();
            $message = '';

            if (!$user->specialite) {
                $message = 'Vous devez d abord ajouter une specialite pour pouvoir publier du contenu. Veuillez completer votre profil.';
            } elseif ($user->isEnseignant() && !$user->hasSpecialiteReference()) {
                $message = 'Publication impossible avec une specialite personnalisee. Seules les specialites de reference autorisent la publication.';
            }

            $redirectRoute = $user->isEnseignant() ? 'enseignant.dashboard' : 'etudiant.dashboard';

            return redirect()->route($redirectRoute)
                ->withErrors([
                    'access' => $message,
                ]);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:cours,td,tp,examen,article,livre,correction',
            'module' => 'required|string|max:255',
            'fichier' => 'required|file|max:51200',
            'tags' => 'nullable|array',
            'is_offline_available' => 'boolean',
        ]);

        if (Schema::hasColumns('resources', ['specialite', 'niveau'])) {
            $validated += $request->validate([
                'specialite' => 'required|string|max:255',
                'niveau' => 'required|in:L1,L2,L3,M1,M2',
            ]);
        }

        $file = $request->file('fichier');
        $path = $file->store('resources', 'local');
        $module = $this->resolveModule($validated, $request);

        $resource = Resource::create([
            ...$validated,
            'module_id' => $module->id,
            'fichier_path' => $path,
            'format' => $file->extension(),
            'taille' => (int) ceil($file->getSize() / 1024),
            'auteur_id' => auth()->id(),
            'statut' => auth()->user()->isEnseignant() ? 'publie' : 'en_attente',
            'is_offline_available' => $request->boolean('is_offline_available', false),
        ]);

        return redirect()->route('resources.show', $resource)
            ->with(
                'success',
                auth()->user()->isEnseignant()
                    ? 'Ressource publiee avec succes'
                    : 'Ressource soumise pour validation'
            );
    }

    protected function resolveModule(array &$validated, Request $request): Module
    {
        $moduleName = trim((string) $validated['module']);
        unset($validated['module']);

        $niveau = $validated['niveau'] ?? $request->input('niveau');

        $existing = Module::query()
            ->whereRaw('LOWER(intitule) = ?', [mb_strtolower($moduleName)])
            ->when($niveau, fn ($query) => $query->where('niveau', $niveau))
            ->first();

        if ($existing) {
            return $existing;
        }

        $responsableId = auth()->id();
        if (! auth()->user()->isEnseignant() && ! auth()->user()->isAdmin()) {
            $responsableId = User::query()
                ->whereIn('role', ['administrateur', 'enseignant'])
                ->value('id') ?? auth()->id();
        }

        return Module::create([
            'code' => $this->generateModuleCode($moduleName, (string) $niveau),
            'intitule' => $moduleName,
            'niveau' => $niveau ?: 'L1',
            'responsable_id' => $responsableId,
        ]);
    }

    protected function generateModuleCode(string $moduleName, string $niveau): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $moduleName) ?: $moduleName), 0, 3));
        $prefix = $prefix !== '' ? $prefix : 'MOD';
        $baseCode = $prefix.$niveau;
        $code = $baseCode;
        $counter = 1;

        while (Module::where('code', $code)->exists()) {
            $code = $baseCode.str_pad((string) $counter, 2, '0', STR_PAD_LEFT);
            $counter++;
        }

        return $code;
    }

    public function download(Resource $resource)
    {
        if ($resource->statut !== 'publie') {
            abort(403);
        }

        $resource->downloads()->create([
            'user_id' => auth()->id(),
            'downloaded_at' => now(),
            'ip_address' => request()->ip(),
            'was_offline' => ! request()->has('online'),
        ]);

        $resource->increment('downloads_count');

        return Storage::disk('local')->download(
            $resource->fichier_path,
            $resource->titre.'.'.$resource->format
        );
    }

    public function annotate(Request $request, Resource $resource)
    {
        $validated = $request->validate([
            'page' => 'nullable|integer',
            'contenu' => 'required|string',
            'position' => 'nullable|json',
            'type' => 'required|in:note,surlignage,marqueur',
        ]);

        $annotation = $resource->annotations()->create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return response()->json($annotation);
    }

    public function myResources()
    {
        $resources = auth()->user()->resources()->with('module')->latest()->get();

        return view('resources.my', compact('resources'));
    }
}
