@extends('layouts.app')

@section('title', 'Mes ressources')

@section('content')
<div class="card">
    <h1>Mes ressources</h1>
    <p>Retrouvez ici les ressources que vous avez ajoutees.</p>
</div>

<div class="grid">
    @forelse($resources as $resource)
        <div class="card">
            <h3>{{ $resource->titre }}</h3>
            <p><strong>Module:</strong> {{ $resource->module->intitule }}</p>
            <p><strong>Statut:</strong> {{ $resource->statut }}</p>
            <a class="btn btn-secondary" href="{{ route('resources.show', $resource) }}">Voir</a>
        </div>
    @empty
        <div class="card">Aucune ressource pour le moment.</div>
    @endforelse
</div>
@endsection
