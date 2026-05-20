@extends('layouts.app')

@section('title', 'Modules')

@section('content')
<div class="grid" style="grid-template-columns: minmax(320px, 420px) 1fr; align-items:start;">
    <div class="card">
        <h1>Ajouter un module</h1>
        <form method="POST" action="{{ route('admin.modules.store') }}" class="form-grid" style="margin-top:1rem;">
            @csrf
            <div>
                <label for="code">Code</label>
                <input class="input" id="code" name="code" type="text" value="{{ old('code') }}" placeholder="INF101" required>
            </div>
            <div>
                <label for="intitule">Intitule</label>
                <input class="input" id="intitule" name="intitule" type="text" value="{{ old('intitule') }}" required>
            </div>
            <div>
                <label for="niveau">Niveau</label>
                <select class="select" id="niveau" name="niveau" required>
                    <option value="">Choisir un niveau</option>
                    @foreach(['L1', 'L2', 'L3', 'M1', 'M2'] as $niveau)
                        <option value="{{ $niveau }}" @selected(old('niveau') === $niveau)>{{ $niveau }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="responsable_id">Responsable</label>
                <select class="select" id="responsable_id" name="responsable_id" required>
                    <option value="">Choisir un enseignant</option>
                    @foreach($enseignants as $enseignant)
                        <option value="{{ $enseignant->id }}" @selected((string) old('responsable_id') === (string) $enseignant->id)>
                            {{ $enseignant->fullName() }} - {{ $enseignant->identifiant ?: $enseignant->email }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Enregistrer le module</button>
        </form>
    </div>

    <div class="card">
        <h1>Modules</h1>
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Intitule</th>
                    <th>Niveau</th>
                    <th>Responsable</th>
                    <th>Ressources</th>
                </tr>
            </thead>
            <tbody>
                @forelse($modules as $module)
                    <tr>
                        <td>{{ $module->code }}</td>
                        <td>{{ $module->intitule }}</td>
                        <td>{{ $module->niveau }}</td>
                        <td>{{ $module->responsable?->fullName() }}</td>
                        <td>{{ $module->resources->count() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Aucun module disponible.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
