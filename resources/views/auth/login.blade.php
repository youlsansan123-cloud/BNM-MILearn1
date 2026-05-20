@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<style>
    .auth-container {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        position: relative;
        z-index: 1;
    }

    .auth-card {
        width: 100%;
        max-width: 450px;
        position: relative;
        animation: slideUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .auth-card h1 {
        background: linear-gradient(135deg, var(--primary), var(--neon-cyan));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
        font-weight: 800;
        margin: 0 0 1rem 0;
        letter-spacing: -0.02em;
    }

    .auth-subtitle {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin-bottom: 2rem;
        line-height: 1.5;
    }

    .form-grid {
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        user-select: none;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: var(--primary);
    }

    .checkbox-wrapper label {
        margin: 0;
        cursor: pointer;
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.95rem;
    }

    .auth-link {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--card-border);
    }

    .auth-link p {
        margin: 0 0 0.5rem 0;
        color: var(--text-secondary);
        font-size: 0.95rem;
    }

    .auth-link a {
        color: var(--primary);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .auth-link a:hover {
        color: var(--neon-cyan);
        text-decoration: underline;
    }

    /* Animated gradient background */
    .gradient-orb {
        position: fixed;
        border-radius: 50%;
        filter: blur(120px);
        pointer-events: none;
        z-index: 0;
        animation: float 15s ease-in-out infinite;
    }

    .gradient-orb-1 {
        width: 600px;
        height: 600px;
        top: -200px;
        left: -200px;
        background: radial-gradient(circle, rgba(0, 212, 255, 0.25), transparent);
        animation-delay: 0s;
    }

    .gradient-orb-2 {
        width: 500px;
        height: 500px;
        bottom: -150px;
        right: -150px;
        background: radial-gradient(circle, rgba(157, 78, 221, 0.2), transparent);
        animation-delay: 7s;
    }

    .gradient-orb-3 {
        width: 400px;
        height: 400px;
        top: 50%;
        right: -100px;
        background: radial-gradient(circle, rgba(0, 212, 255, 0.15), transparent);
        animation-delay: 3s;
        opacity: 0.5;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(50px, -50px) scale(1.05); }
        50% { transform: translate(0, -100px) scale(1); }
        75% { transform: translate(-50px, -50px) scale(0.95); }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .error-message {
        color: var(--error);
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    @media (max-width: 640px) {
        .auth-card h1 {
            font-size: 1.75rem;
        }

        .auth-container {
            padding: 1rem;
        }
    }
</style>

<div class="gradient-orb gradient-orb-1"></div>
<div class="gradient-orb gradient-orb-2"></div>
<div class="gradient-orb gradient-orb-3"></div>

<div class="auth-container">
    <div class="card auth-card">
        <h1>Connexion</h1>
        <p class="auth-subtitle">Accédez à votre espace d'apprentissage mathématique et informatique</p>

        <form method="POST" action="{{ route('login') }}" class="form-grid">
            @csrf

            <div>
                <label for="email">Adresse email</label>
                <input 
                    class="input" 
                    id="email" 
                    name="email" 
                    type="email" 
                    value="{{ old('email') }}" 
                    placeholder="exemple@universite.fr"
                    required 
                    autofocus
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="password">Mot de passe</label>
                <input 
                    class="input" 
                    id="password" 
                    name="password" 
                    type="password" 
                    placeholder="••••••••"
                    required
                >
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="checkbox-wrapper">
                <input 
                    type="checkbox" 
                    id="remember" 
                    name="remember" 
                    value="1"
                >
                <label for="remember">Se souvenir de moi</label>
            </div>

            <button class="btn btn-primary" type="submit" style="width: 100%; margin-top: 0.5rem;">
                Se connecter
                <span style="font-size: 1.1em;">→</span>
            </button>
        </form>

        <div class="auth-link">
            <p>Pas encore de compte ?</p>
            <a href="{{ route('register.form') }}">Créer un compte maintenant</a>
        </div>
    </div>
</div>
@endsection
