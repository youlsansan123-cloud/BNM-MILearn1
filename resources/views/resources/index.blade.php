@extends('layouts.app')

@section('title', 'MILearn - Catalogue')

@section('content')
<style>
    .hero-panel {
        background:
            linear-gradient(135deg, rgba(30, 58, 138, 0.97), rgba(59, 130, 246, 0.88) 50%, rgba(18, 198, 60, 0.22) 100%),
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.22), transparent 35%);
        color: white;
        border: none;
        box-shadow: 0 26px 50px rgba(30, 58, 138, 0.22);
    }

    .hero-panel::before {
        background: radial-gradient(circle, rgba(255, 255, 255, 0.14), transparent 72%);
    }

    .hero-copy h1 {
        margin: 0 0 0.55rem;
        font-size: clamp(2rem, 4vw, 3.1rem);
        line-height: 1.02;
    }

    .hero-copy p {
        margin: 0;
        max-width: 680px;
        color: rgba(255, 255, 255, 0.86);
        font-size: 1.02rem;
    }

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.95rem;
        padding: 0.4rem 0.8rem;
        border-radius: 999px;
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.16);
        color: rgba(255,255,255,0.9);
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .hero-kicker::before {
        content: "";
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background: linear-gradient(180deg, #8aff9f, #12c63c);
        box-shadow: 0 0 0 5px rgba(18,198,60,0.12);
    }

    .filter-shell {
        margin-top: 1.25rem;
        padding: 1rem;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(8px);
    }

    .resource-card {
        display: flex;
        flex-direction: column;
        min-height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .resource-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 28px 52px rgba(30, 58, 138, 0.14);
    }

    .pill {
        display: inline-flex;
        align-items: center;
        padding: 0.32rem 0.72rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .pill-type {
        background: rgba(59, 130, 246, 0.12);
        color: #1d4ed8;
    }

    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.45rem 0.7rem;
        border-radius: 12px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 0.84rem;
        font-weight: 700;
    }

    .resource-footer {
        margin-top: auto;
        padding-top: 1rem;
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
</style>

<div class="card hero-panel">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1.25rem;flex-wrap:wrap;">
        <div class="hero-copy">
            <span class="hero-kicker">MILearn</span>
            <h1>Catalogue des documents</h1>
            <p>Explorez une bibliotheque vivante de cours, articles et supports academiques, avec un classement plus clair par specialite, niveau et type.</p>
        </div>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            @auth
                @if(auth()->user()->canPublishResources())
                    <a class="btn btn-accent" href="{{ auth()->user()->isEtudiant() ? route('etudiant.resources.create') : route('resources.create') }}">Publier un document</a>
                @endif
            @endauth
        </div>
    </div>

    <div class="filter-shell">
        <form method="GET" action="{{ route('resources.index') }}" class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); align-items: end;">
            <div>
                <label for="q" style="color:white;">Recherche</label>
                <input class="input" id="q" name="q" type="text" value="{{ request('q') }}" placeholder="Titre, description, tag">
            </div>
            <div>
                <label for="specialite" style="color:white;">Specialite</label>
                <select class="select" id="specialite" name="specialite">
                    <option value="">Toutes</option>
                    @foreach($specialites as $specialite)
                        <option value="{{ $specialite }}" @selected(request('specialite') === $specialite)>{{ $specialite }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="niveau" style="color:white;">Niveau</label>
                <select class="select" id="niveau" name="niveau">
                    <option value="">Tous</option>
                    @foreach(['L1', 'L2', 'L3', 'M1', 'M2'] as $niveau)
                        <option value="{{ $niveau }}" @selected(request('niveau') === $niveau)>{{ $niveau }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="type" style="color:white;">Type</label>
                <select class="select" id="type" name="type">
                    <option value="">Tous</option>
                    @foreach(['cours', 'td', 'tp', 'examen', 'article', 'livre', 'correction'] as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ strtoupper($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button class="btn btn-primary" type="submit" style="width:100%;">Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="grid">
    @forelse($resources as $resource)
        <article class="card resource-card">
            <div style="display:flex;justify-content:space-between;gap:1rem;align-items:flex-start;">
                <strong style="font-size:1.08rem;line-height:1.3;">{{ $resource->titre }}</strong>
                <span class="pill pill-type">{{ $resource->type }}</span>
            </div>

            <p style="color:#64748b;line-height:1.65;">{{ $resource->description ?: 'Aucune description fournie.' }}</p>

            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.9rem;">
                <span class="meta-chip">{{ $resource->specialite ?: 'Specialite' }}</span>
                <span class="meta-chip">{{ $resource->niveau ?: 'Niveau' }}</span>
                <span class="meta-chip">{{ $resource->module->intitule }}</span>
            </div>

            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.9rem;border-radius:16px;background:linear-gradient(180deg,#f8fbff,#eff6ff);border:1px solid #dbeafe;">
                <img src="{{ $resource->auteur->photoUrl() }}" alt="Photo de {{ $resource->auteur->fullName() }}" style="width:54px;height:54px;border-radius:50%;object-fit:cover;border:2px solid rgba(59,130,246,0.16);">
                <div>
                    <div style="font-weight:700;">{{ $resource->auteur->fullName() }}</div>
                    <div style="color:#64748b;font-size:0.92rem;">Identifiant: {{ $resource->auteur->identifiant ?: '-' }}</div>
                </div>
            </div>

            <div class="resource-footer">
                <a class="btn btn-secondary" href="{{ route('resources.show', $resource) }}">Consulter</a>
                @auth
                    <a class="btn btn-primary" href="{{ route('resources.download', $resource) }}">Telecharger</a>
                @endauth
            </div>
        </article>
    @empty
        <div class="card">
            <h3 style="margin-top:0;">Aucune ressource publiee</h3>
            <p style="color:#64748b;margin-bottom:0;">Essayez une autre combinaison de filtres ou publiez un nouveau document.</p>
        </div>
    @endforelse
</div>

<div style="margin-top:1.5rem;">
    {{ $resources->links() }}
</div>
@endsection
