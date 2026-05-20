@extends('layouts.app')

@section('title', 'Espace etudiant')

@section('content')
<div class="card">
    <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
        <img src="{{ auth()->user()->photoUrl() }}" alt="Photo de profil" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:1px solid #d1d5db;">
        <div>
            <h1 style="margin:0;">Espace etudiant</h1>
            <p style="margin:0.35rem 0;"><strong>{{ auth()->user()->fullName() }}</strong></p>
            <p style="margin:0.25rem 0;color:#6b7280;">Identifiant: {{ auth()->user()->identifiant ?: '-' }}</p>
            <p style="margin:0.25rem 0;color:#6b7280;">Email: {{ auth()->user()->email }}</p>
            <p style="margin:0.35rem 0;"><a href="{{ route('profile.edit') }}" style="color:#2563eb;text-decoration:none;font-size:0.875rem;">Voir mon profil →</a></p>
        </div>
    </div>
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1.25rem;">
        <a class="btn btn-primary" href="{{ route('resources.index') }}">Catalogue</a>
        <a class="btn btn-secondary" href="{{ route('resources.index') }}">Telecharger des documents</a>
        <a class="btn btn-secondary" href="{{ route('resources.my') }}">Mes ressources</a>
        @if(auth()->user()->canPublishResources())
            <a class="btn btn-accent" href="{{ route('etudiant.resources.create') }}">Publier un document</a>
        @endif
    </div>
    <p style="margin-top:1rem;color:#6b7280;">
        Les publications etudiantes sont soumises a validation par un administrateur avant mise en ligne.
    </p>
</div>
@endsection
