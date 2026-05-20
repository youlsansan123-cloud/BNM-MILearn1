@extends('layouts.app')

@section('title', 'Ressources en attente')

@section('content')
<div class="card">
    <h1>Ressources en attente</h1>
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Module</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($resources as $resource)
                <tr>
                    <td>{{ $resource->titre }}</td>
                    <td>{{ $resource->auteur->fullName() }}</td>
                    <td>{{ $resource->module->intitule }}</td>
                    <td style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                        <form method="POST" action="{{ route('admin.validate', $resource) }}">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <button class="btn btn-primary" type="submit">Approuver</button>
                        </form>
                        <form method="POST" action="{{ route('admin.validate', $resource) }}">
                            @csrf
                            <input type="hidden" name="action" value="reject">
                            <button class="btn btn-danger" type="submit">Rejeter</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune ressource en attente.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
