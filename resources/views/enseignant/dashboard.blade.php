@extends('layouts.app')

@section('title', 'Espace enseignant')

@section('content')
<div class="card">
    <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
        <img src="{{ auth()->user()->photoUrl() }}" alt="Photo de profil" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:1px solid #d1d5db;">
        <div>
            <h1 style="margin:0;">Espace enseignant</h1>
            <p style="margin:0.35rem 0;"><strong>{{ auth()->user()->fullName() }}</strong></p>
            <p style="margin:0.25rem 0;color:#6b7280;">Identifiant: {{ auth()->user()->identifiant ?: '-' }}</p>
            <p style="margin:0.25rem 0;color:#6b7280;">Specialite: {{ auth()->user()->specialite ?: '-' }}</p>
            <p style="margin:0.25rem 0;color:#6b7280;">Email: {{ auth()->user()->email }}</p>
            <p style="margin:0.35rem 0;"><a href="{{ route('profile.edit') }}" style="color:#2563eb;text-decoration:none;font-size:0.875rem;">Modifier mon profil →</a></p>
        </div>
    </div>
    @if(! auth()->user()->canPublishResources())
        <div class="alert alert-warning" style="margin-top:1rem;">
            @if(! auth()->user()->specialite)
                <strong>Specialite manquante :</strong> Vous devez d abord ajouter une specialite a votre profil pour pouvoir publier du contenu. 
                <a href="{{ route('profile.edit') }}" style="text-decoration:underline;">Completer votre profil →</a>
            @else
                <strong>Specialite personnalisee :</strong> Votre specialite est personnalisee. Vous pouvez consulter le catalogue, rechercher et telecharger des documents, mais pas publier de contenu. 
                <a href="{{ route('profile.edit') }}" style="text-decoration:underline;">Changer de specialite →</a>
            @endif
        </div>
    @else
        <div class="alert alert-success" style="margin-top:1rem;">
            Vos publications peuvent etre diffusees depuis cet espace.
        </div>
    @endif
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1.25rem;">
        <a class="btn btn-primary" href="{{ route('resources.index') }}">Catalogue</a>
        <a class="btn btn-secondary" href="{{ route('resources.index') }}">Telecharger des documents</a>
        <a class="btn btn-secondary" href="{{ route('resources.my') }}">Mes ressources</a>
        @if(auth()->user()->canPublishResources())
            <a class="btn btn-accent" href="{{ route('resources.create') }}">Publier un document</a>
        @endif
    </div>
</div>
@endsection
