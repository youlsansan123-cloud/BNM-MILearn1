<?php

namespace App\Http\Controllers;

use App\Models\DownloadLog;
use App\Models\Module;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'resources' => Resource::count(),
            'pending' => Resource::enAttente()->count(),
            'downloads' => DownloadLog::count(),
            'offline_ready' => Resource::pourOffline()->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function pendingResources()
    {
        $resources = Resource::enAttente()->with(['auteur', 'module'])->latest()->get();

        return view('admin.pending', compact('resources'));
    }

    public function validateResource(Resource $resource, Request $request)
    {
        $resource->update([
            'statut' => $request->action === 'approve' ? 'publie' : 'rejete',
        ]);

        return back()->with(
            'success',
            'Ressource '.($request->action === 'approve' ? 'approuvee' : 'rejetee')
        );
    }

    public function users()
    {
        $users = User::withCount('resources')->latest()->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function toggleUser(User $user)
    {
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Statut utilisateur mis a jour');
    }

    public function modules()
    {
        $modules = Module::with(['responsable', 'resources'])->get();
        $enseignants = User::where('role', 'enseignant')->orderBy('nom')->orderBy('prenom')->get();

        return view('admin.modules', compact('modules', 'enseignants'));
    }

    public function storeModule(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:modules',
            'intitule' => 'required',
            'niveau' => 'required|in:L1,L2,L3,M1,M2',
            'responsable_id' => 'required|exists:users,id',
        ]);

        Module::create($validated);

        return back()->with('success', 'Module cree');
    }
}
