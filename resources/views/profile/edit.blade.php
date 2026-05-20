@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="card" style="max-width:700px;margin:0 auto;">
    <h1>Mon profil</h1>
    
    <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;margin-bottom:1.5rem;">
        <img src="{{ $user->photoUrl() }}" alt="Photo de profil" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:1px solid #d1d5db;">
        <div>
            <p style="margin:0;"><strong>{{ $user->fullName() }}</strong></p>
            <p style="margin:0.25rem 0;color:#6b7280;">{{ ucfirst($user->role) }}</p>
            <p style="margin:0.25rem 0;color:#6b7280;">Email: {{ $user->email }}</p>
            <p style="margin:0.25rem 0;color:#6b7280;">Identifiant: {{ $user->identifiant ?: '-' }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="card" style="background:#fee2e2;border:1px solid #fca5a5;margin-bottom:1rem;">
            <ul style="margin:0;padding-left:1.25rem;color:#991b1b;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="card" style="background:#dcfce7;border:1px solid #86efac;margin-bottom:1rem;">
            <p style="margin:0;color:#15803d;">✓ {{ session('success') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <h2 style="font-size:1.125rem;margin-top:1.5rem;margin-bottom:1rem;">Specialite</h2>
        
        <div>
            <label for="specialite_selection">Specialite</label>
            <select class="select" id="specialite_selection" name="specialite_selection" required>
                <option value="">-- Pas de specialite --</option>
                @foreach($specialitesReference as $specialite)
                    <option value="{{ $specialite }}" @selected(($user->specialite === $specialite || old('specialite_selection') === $specialite))>{{ $specialite }}</option>
                @endforeach
                <option value="AUTRE" @selected((old('specialite_selection') === 'AUTRE' || ($user->specialite && !in_array(mb_strtoupper((string) $user->specialite), $specialitesReference, true))))>Autre</option>
            </select>
        </div>

        <div id="specialite-autre-field" style="display:none;margin-top:1rem;">
            <label for="specialite_autre">Votre specialite</label>
            <input class="input" id="specialite_autre" name="specialite_autre" type="text" value="{{ old('specialite_autre', $user->specialite && !in_array(mb_strtoupper((string) $user->specialite), $specialitesReference, true) ? $user->specialite : '') }}">
            <p style="margin:0.5rem 0 0;color:#92400e;">
                Une specialite personnalisee donne acces au catalogue, aux publications, a la recherche et au telechargement, mais pas a la publication de contenu.
            </p>
        </div>

        @if($user->isEnseignant())
            <div class="card" style="background:#eff6ff;border:1px solid #bfdbfe;margin-top:1.5rem;">
                <p style="margin:0;color:#1e40af;">
                    <strong>Information importante :</strong> Seules les specialites de reference (ACTUARIAT, MIAGE, MECANIQUE, MATHEMATIQUES, INFORMATIQUE) permettent la publication de contenu. Les specialites personnalisees donnent acces au catalogue, mais pas a la publication.
                </p>
            </div>
        @endif

        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1.5rem;">
            <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-secondary" href="{{ auth()->user()->role === 'enseignant' ? route('enseignant.dashboard') : route('etudiant.dashboard') }}">Retour</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const specialiteSelection = document.getElementById('specialite_selection');
    const specialiteAutreField = document.getElementById('specialite-autre-field');

    function syncSpecialiteFields() {
        specialiteAutreField.style.display = specialiteSelection.value === 'AUTRE' ? 'block' : 'none';
    }

    specialiteSelection.addEventListener('change', syncSpecialiteFields);
    syncSpecialiteFields();
</script>
@endpush
@endsection
