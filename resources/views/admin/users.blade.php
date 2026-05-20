@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
<div class="card">
    <h1>Utilisateurs</h1>
    <table>
        <thead>
            <tr>
                <th>Profil</th>
                <th>Identifiant</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actif</th>
                <th>Ressources</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <img src="{{ $user->photoUrl() }}" alt="Photo de {{ $user->fullName() }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:1px solid #d1d5db;">
                            <div>
                                <strong>{{ $user->fullName() }}</strong><br>
                                <span style="color:#6b7280;">{{ $user->specialite ?: 'Aucune specialite' }}</span>
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->identifiant ?: '-' }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->is_active ? 'Oui' : 'Non' }}</td>
                    <td>{{ $user->resources_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.toggle-user', $user) }}">
                            @csrf
                            <button class="btn btn-secondary" type="submit">
                                {{ $user->is_active ? 'Desactiver' : 'Activer' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:1rem;">{{ $users->links() }}</div>
</div>
@endsection
