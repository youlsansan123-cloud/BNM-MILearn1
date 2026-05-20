<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1e3a8a">
    <meta name="description" content="MILearn - Plateforme numerique du departement Mathematiques et Informatique">
    <title>@yield('title', 'MILearn')</title>
    <link rel="manifest" href="/manifest.json">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            /* Couleurs principales futuristes */
            --primary: #00d4ff;
            --primary-dark: #0099cc;
            --secondary: #9d4edd;
            --accent: #3a86ff;
            --accent-soft: #8338ec;
            --neon-pink: #ff006e;
            --neon-cyan: #00f5ff;
            --neon-purple: #a371d7;
            
            /* Neutral & Text */
            --bg-dark: #0f0f23;
            --bg-darker: #0a0a14;
            --surface: rgba(30, 30, 50, 0.8);
            --surface-light: rgba(50, 50, 80, 0.6);
            --card: rgba(20, 20, 35, 0.85);
            --card-border: rgba(0, 212, 255, 0.15);
            --text-primary: #f5f5f7;
            --text-secondary: #b8b8c0;
            --text-tertiary: #86868b;
            
            /* Functional */
            --success: #00d084;
            --warning: #ff9500;
            --danger: #ff3b30;
            --error: #ff453a;
            
            /* Shadows & Effects */
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 16px 40px rgba(0, 0, 0, 0.5);
            --shadow-neon: 0 0 20px rgba(0, 212, 255, 0.3);
            --glow-blue: 0 0 30px rgba(58, 134, 255, 0.5);
            --glow-purple: 0 0 30px rgba(157, 78, 221, 0.4);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', sans-serif;
            color: var(--text-primary);
            background: var(--bg-dark);
            position: relative;
            overflow-x: hidden;
            letter-spacing: -0.01em;
        }

        /* Animated background orbs */
        body::before,
        body::after {
            content: "";
            position: fixed;
            z-index: 0;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            pointer-events: none;
            animation: float 20s ease-in-out infinite;
        }

        body::before {
            width: 500px;
            height: 500px;
            top: -100px;
            left: -100px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.3), transparent 70%);
            animation-delay: 0s;
        }

        body::after {
            width: 400px;
            height: 400px;
            bottom: -50px;
            right: -50px;
            background: radial-gradient(circle, rgba(157, 78, 221, 0.25), transparent 70%);
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            25% { transform: translate(30px, -50px); }
            50% { transform: translate(0, -100px); }
            75% { transform: translate(-40px, -50px); }
        }

        @keyframes shimmer {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        a { color: var(--neon-cyan); text-decoration: none; transition: all 0.3s ease; }
        a:hover { color: var(--primary); }

        /* Navbar Styles */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid var(--card-border);
            background: rgba(15, 15, 35, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }

        .navbar::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            opacity: 0.6;
        }

        .navbar-content,
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .logo:hover .brand-mark {
            transform: scale(1.05) rotateZ(-2deg);
            filter: drop-shadow(0 0 20px rgba(0, 212, 255, 0.4));
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), var(--neon-purple));
            box-shadow: var(--glow-blue);
            transition: all 0.3s ease;
        }

        .brand-mark svg {
            width: 70%;
            height: 70%;
            display: block;
            filter: brightness(1.2);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .brand-title {
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            background: linear-gradient(135deg, var(--primary), var(--neon-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-subtitle {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-tertiary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .nav-links a,
        .nav-links button {
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            padding: 0.6rem 1rem;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .nav-links a::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(157, 78, 221, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .nav-links a:hover,
        .nav-links button:hover {
            color: var(--primary);
            transform: translateY(-2px);
            background: rgba(0, 212, 255, 0.1);
        }

        .nav-links a:hover::before {
            opacity: 1;
        }

        .nav-links button {
            background: none;
            border: none;
            cursor: pointer;
            font: inherit;
        }

        .container {
            padding-top: 3rem;
            padding-bottom: 3rem;
            position: relative;
            z-index: 1;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--card-border);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: var(--shadow-lg), var(--glow-blue);
            transform: translateY(-4px);
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 0;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.1), transparent 70%);
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover::before {
            opacity: 1;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.85rem 1.5rem;
            border-radius: 12px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.02em;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .btn::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn:hover::before {
            transform: translateX(100%);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--neon-purple));
            color: white;
            box-shadow: var(--glow-blue);
        }

        .btn-primary:hover {
            box-shadow: var(--shadow-lg), 0 0 40px rgba(58, 134, 255, 0.6);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--primary), var(--neon-cyan));
            color: #000;
            font-weight: 700;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }

        .btn-secondary:hover {
            box-shadow: var(--shadow-lg), 0 0 40px rgba(0, 212, 255, 0.6);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--neon-pink), #ff1744);
            color: white;
            box-shadow: 0 0 20px rgba(255, 0, 110, 0.3);
        }

        .btn-accent:hover {
            box-shadow: var(--shadow-lg), 0 0 40px rgba(255, 0, 110, 0.5);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--error), var(--danger));
            color: white;
            box-shadow: 0 0 20px rgba(255, 67, 58, 0.3);
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        /* Alerts */
        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: 14px;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
            animation: slideUp 0.4s ease both;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(0, 208, 132, 0.15), rgba(0, 208, 132, 0.05));
            border-color: rgba(0, 208, 132, 0.3);
            color: var(--success);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(255, 149, 0, 0.15), rgba(255, 149, 0, 0.05));
            border-color: rgba(255, 149, 0, 0.3);
            color: var(--warning);
        }

        .alert-error,
        .alert-danger {
            background: linear-gradient(135deg, rgba(255, 67, 58, 0.15), rgba(255, 67, 58, 0.05));
            border-color: rgba(255, 67, 58, 0.3);
            color: var(--error);
        }

        /* Forms */
        .form-grid {
            display: grid;
            gap: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: 0.01em;
        }

        .input,
        .select,
        textarea {
            width: 100%;
            padding: 0.95rem 1rem;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            background: rgba(50, 50, 80, 0.4);
            color: var(--text-primary);
            font: inherit;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            letter-spacing: 0.01em;
        }

        .input::placeholder,
        textarea::placeholder {
            color: var(--text-tertiary);
        }

        .input:focus,
        .select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(50, 50, 80, 0.6);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.2), var(--glow-blue);
            transform: translateY(-1px);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th,
        td {
            padding: 1rem 1.2rem;
            border-bottom: 1px solid var(--card-border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-tertiary);
            background: rgba(0, 212, 255, 0.05);
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: rgba(0, 212, 255, 0.08);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            padding: 1.5rem;
            border-radius: 14px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent, rgba(0, 212, 255, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(0, 212, 255, 0.3);
            transform: translateY(-4px);
            box-shadow: var(--glow-blue);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--neon-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Offline indicator */
        #offline-indicator {
            display: none;
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            background: linear-gradient(135deg, var(--error), var(--danger));
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: var(--shadow-lg), 0 0 30px rgba(255, 67, 58, 0.4);
            z-index: 1000;
            animation: slideUp 0.3s ease both;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
                gap: 0.5rem;
            }

            .nav-links a,
            .nav-links button {
                width: 100%;
                text-align: center;
            }

            .container {
                padding: 1.5rem 1rem;
            }

            .card {
                padding: 1.5rem;
                border-radius: 14px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('home') }}" class="logo">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 220 132" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo MI">
                        <defs>
                            <linearGradient id="miBlue" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#4b49da"/>
                                <stop offset="100%" stop-color="#2f2cb9"/>
                            </linearGradient>
                            <linearGradient id="miGreen" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#10c83b"/>
                                <stop offset="100%" stop-color="#1ee05f"/>
                            </linearGradient>
                        </defs>
                        <path d="M8 118h55l18-24h-9l-15 17H15z" fill="url(#miGreen)"/>
                        <path d="M76 118h48l18-24h-9l-15 17H83z" fill="url(#miGreen)"/>
                        <path d="M144 118h66v-7h-60z" fill="url(#miGreen)"/>
                        <path d="M10 105 54 44h57l-42 61z" fill="url(#miBlue)"/>
                        <path d="M77 105V44h59l-22 31v30z" fill="url(#miBlue)"/>
                        <path d="M132 105V44h59v61z" fill="url(#miBlue)"/>
                        <circle cx="170" cy="26" r="20" fill="url(#miBlue)"/>
                        <path d="M205 20c6 8 8 20 1 31-3 6-8 10-13 13l4 6c8-4 15-10 19-19 7-16 3-28-4-37z" fill="url(#miGreen)"/>
                        <path d="M177 51v49h8V83c2 5 7 10 13 14l4-6c-6-4-10-8-12-13 3-2 5-5 5-9 0-6-4-10-9-10-5 0-9 4-9 10 0 5 2 8 4 11v-29zm8 15c2 0 3 2 3 4s-1 4-3 4-3-2-3-4 1-4 3-4z" fill="#ffffff"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-title">MILearn</span>
                    <span class="brand-subtitle">Mathematiques et Informatique</span>
                </span>
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('resources.index') }}">Catalogue</a></li>
                @auth
                    @if(auth()->user()->isEtudiant())
                        <li><a href="{{ route('etudiant.dashboard') }}">Mon espace</a></li>
                    @elseif(auth()->user()->isEnseignant())
                        <li><a href="{{ route('enseignant.dashboard') }}">Espace enseignant</a></li>
                    @else
                        <li><a href="{{ route('admin.dashboard') }}">Administration</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Deconnexion ({{ auth()->user()->prenom }})</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <div id="offline-indicator">Mode hors connexion</div>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert" style="background:linear-gradient(135deg,#fee2e2,#fff1f2);border-color:rgba(220,38,38,0.18);color:#991b1b;">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        const offlineIndicator = document.getElementById('offline-indicator');
        const syncOfflineState = () => {
            offlineIndicator.style.display = navigator.onLine ? 'none' : 'block';
        };
        window.addEventListener('online', syncOfflineState);
        window.addEventListener('offline', syncOfflineState);
        syncOfflineState();
    </script>
    @stack('scripts')
</body>
</html>
