@extends('layouts.app')

@section('title', $resource->titre)

@section('content')
<div class="card">
    <h1>{{ $resource->titre }}</h1>
    <p style="color:#6b7280;">{{ $resource->description ?: 'Aucune description disponible.' }}</p>

    <div style="display:flex;align-items:center;gap:1rem;margin:1rem 0 1.5rem;">
        <img src="{{ $resource->auteur->photoUrl() }}" alt="Photo de {{ $resource->auteur->fullName() }}" style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:1px solid #d1d5db;">
        <div>
            <div style="font-size:1.1rem;font-weight:700;">{{ $resource->auteur->fullName() }}</div>
            <div><strong>Identifiant:</strong> {{ $resource->auteur->identifiant ?: '-' }}</div>
            @if($resource->auteur->specialite)
                <div><strong>Specialite:</strong> {{ $resource->auteur->specialite }}</div>
            @endif
        </div>
    </div>

    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-top:1rem;">
        <div><strong>Type:</strong> {{ $resource->type }}</div>
        <div><strong>Specialite:</strong> {{ $resource->specialite }}</div>
        <div><strong>Niveau:</strong> {{ $resource->niveau }}</div>
        <div><strong>Format:</strong> {{ strtoupper($resource->format) }}</div>
        <div><strong>Module:</strong> {{ $resource->module->intitule }}</div>
        <div><strong>Statut:</strong> {{ $resource->statut }}</div>
        <div><strong>Taille:</strong> {{ $resource->taille }} Ko</div>
    </div>

    @if(!empty($resource->tags))
        <div style="margin-top:1rem; display:flex; gap:0.5rem; flex-wrap:wrap;">
            @foreach($resource->tags as $tag)
                <span style="background:#e0e7ff;color:#3730a3;padding:0.3rem 0.6rem;border-radius:999px;">{{ $tag }}</span>
            @endforeach
        </div>
    @endif

    <div style="margin-top:1.5rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
        <a class="btn btn-secondary" href="{{ route('resources.index') }}">Retour au catalogue</a>
        @auth
            <a class="btn btn-primary" href="{{ route('resources.download', $resource) }}">Telecharger</a>
        @endauth
    </div>
</div>
@endsection
