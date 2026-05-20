@extends('layouts.app')

@section('title', 'Ajouter une ressource')

@section('content')
<div class="card" style="max-width:760px;">
    <h1>Ajouter une ressource</h1>
    <p style="color:#6b7280;">
        @if(auth()->user()->isEtudiant())
            Votre document sera soumis a validation par un administrateur avant publication.
        @else
            Les enseignants autorises et les administrateurs peuvent publier des documents ici.
        @endif
    </p>
    <form method="POST" action="{{ auth()->user()->isEtudiant() ? route('etudiant.resources.store') : route('resources.store') }}" enctype="multipart/form-data" class="form-grid" style="margin-top:1rem;">
        @csrf
        <div>
            <label for="titre">Titre</label>
            <input class="input" id="titre" name="titre" type="text" value="{{ old('titre') }}" required>
        </div>
        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>
        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
            <div>
                <label for="type">Type</label>
                <select class="select" id="type" name="type" required>
                    @foreach($types as $type)
                        <option value="{{ $type }}" @selected(old('type') === $type)>{{ strtoupper($type) }}</option>
                    @endforeach
                </select>
            </div>
            @if($hasResourceMetadata)
                <div>
                    <label for="niveau">Niveau</label>
                    <select class="select" id="niveau" name="niveau" required>
                        <option value="">Choisir un niveau</option>
                        @foreach($niveaux as $niveau)
                            <option value="{{ $niveau }}" @selected(old('niveau') === $niveau)>{{ $niveau }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
        @if($hasResourceMetadata)
            <div>
                <label for="specialite">Specialite</label>
                <select class="select" id="specialite" name="specialite" required>
                    <option value="">Choisir une specialite</option>
                    @foreach($specialites as $specialite)
                        <option value="{{ $specialite }}" @selected(old('specialite', auth()->user()->specialite) === $specialite)>{{ $specialite }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <div class="alert alert-warning">
                Les champs supplementaires `specialite` et `niveau` seront disponibles apres execution de `php artisan migrate`.
            </div>
        @endif
        <div>
            <label for="module">Module</label>
            <input class="input" id="module" name="module" type="text" value="{{ old('module') }}" placeholder="Saisissez le nom du module" required>
            <p id="module-help" style="margin-top:0.5rem;color:#6b7280;">
                Saisissez le module manuellement. S'il existe deja, il sera reutilise. Sinon, il sera cree automatiquement.
            </p>
        </div>
        <div>
            <label for="fichier">Fichier</label>
            <input class="input" id="fichier" name="fichier" type="file" required>
        </div>
        <label style="display:flex;gap:0.5rem;align-items:center;">
            <input type="checkbox" name="is_offline_available" value="1" @checked(old('is_offline_available'))>
            <span>Disponible hors connexion</span>
        </label>
        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
</div>

@push('scripts')
<script>
    const niveauField = document.getElementById('niveau');
    const moduleHelp = document.getElementById('module-help');

    niveauField?.addEventListener('change', () => {
        if (!moduleHelp) return;
        if (!niveauField.value) {
            moduleHelp.textContent = 'Saisissez le module manuellement. Il sera rattache au niveau choisi.';
            return;
        }
        moduleHelp.textContent = 'Le module saisi sera rattache au niveau ' + niveauField.value + '.';
    });
</script>
@endpush
@endsection
