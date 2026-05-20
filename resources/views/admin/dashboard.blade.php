@extends('layouts.app')

@section('title', 'Tableau de bord administrateur')

@section('content')
<h1 style="margin-bottom:2rem;">Tableau de bord administrateur</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['users'] }}</div>
        <div class="stat-label">Utilisateurs inscrits</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['resources'] }}</div>
        <div class="stat-label">Ressources totales</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#f59e0b;">{{ $stats['pending'] }}</div>
        <div class="stat-label">En attente de validation</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#10b981;">{{ $stats['downloads'] }}</div>
        <div class="stat-label">Telechargements</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#8b5cf6;">{{ $stats['offline_ready'] }}</div>
        <div class="stat-label">Ressources offline</div>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom:1rem;">Actions rapides</h2>
    <div style="display:flex;gap:1rem;flex-wrap:wrap;">
        <a href="{{ route('admin.pending') }}" class="btn btn-accent">Valider les ressources ({{ $stats['pending'] }})</a>
        <a href="{{ route('admin.users') }}" class="btn btn-primary">Gerer les utilisateurs</a>
        <a href="{{ route('admin.modules') }}" class="btn btn-secondary">Gerer les modules</a>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom:1rem;">Ressources recentes en attente</h2>
    @php
        $recentPending = \App\Models\Resource::enAttente()->with('auteur')->latest()->take(5)->get();
    @endphp

    @if($recentPending->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentPending as $resource)
                    <tr>
                        <td>{{ $resource->titre }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.75rem;">
                                <img src="{{ $resource->auteur->photoUrl() }}" alt="Photo auteur" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                                <div>
                                    <strong>{{ $resource->auteur->fullName() }}</strong><br>
                                    <span style="color:#6b7280;">{{ $resource->auteur->identifiant ?: '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $resource->created_at->format('d/m/Y') }}</td>
                        <td style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                            <form method="POST" action="{{ route('admin.validate', $resource) }}">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-primary">Approuver</button>
                            </form>
                            <form method="POST" action="{{ route('admin.validate', $resource) }}">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-danger">Rejeter</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color:#6b7280;">Aucune ressource en attente de validation.</p>
    @endif
</div>
@endsection
