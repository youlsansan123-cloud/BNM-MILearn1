@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<style>
    .register-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem 1rem;
        animation: slideUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .register-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .register-header h1 {
        background: linear-gradient(135deg, var(--primary), var(--neon-cyan));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2.2rem;
        font-weight: 800;
        margin: 0 0 0.5rem 0;
    }

    .register-header p {
        color: var(--text-secondary);
        font-size: 1rem;
        margin: 0;
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .section-title {
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--card-border);
    }

    .info-box {
        background: linear-gradient(135deg, rgba(0, 212, 255, 0.08), rgba(157, 78, 221, 0.05));
        border: 1px solid var(--card-border);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .info-box strong {
        color: var(--primary);
    }

    .camera-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .camera-button {
        align-self: flex-end;
    }

    .camera-preview {
        border-radius: 12px;
        border: 1px solid var(--card-border);
        overflow: hidden;
        background: rgba(0, 0, 0, 0.5);
        max-height: 300px;
    }

    #camera-preview,
    #photo-preview {
        width: 100%;
        height: auto;
        display: block;
    }

    .button-group {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .submit-button {
        width: 100%;
        margin-top: 1rem;
    }

    .register-footer {
        text-align: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--card-border);
    }

    .register-footer p {
        margin: 0 0 0.5rem 0;
        color: var(--text-secondary);
    }

    .register-footer a {
        color: var(--primary);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .register-footer a:hover {
        color: var(--neon-cyan);
        text-decoration: underline;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .error-message {
        color: var(--error);
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }

    @media (max-width: 640px) {
        .camera-section {
            grid-template-columns: 1fr;
        }

        .register-header h1 {
            font-size: 1.75rem;
        }
    }
</style>

<div class="register-container">
    <div class="card">
        <div class="register-header">
            <h1>Créer un compte</h1>
            <p>Rejoignez notre plateforme d'apprentissage mathématique et informatique</p>
        </div>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="form-grid">
            @csrf

            <!-- Informations personnelles -->
            <div class="form-section">
                <h2 class="section-title">Informations personnelles</h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label for="nom">Nom</label>
                        <input class="input" id="nom" name="nom" type="text" value="{{ old('nom') }}" placeholder="Dupont" required>
                        @error('nom')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="prenom">Prénom</label>
                        <input class="input" id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" placeholder="Jean" required>
                        @error('prenom')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="margin-top: 1.5rem;">
                    <label for="email">Adresse email</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="jean.dupont@universite.fr" required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
                    <div>
                        <label for="role">Rôle</label>
                        <select class="select" id="role" name="role" required>
                            <option value="">Sélectionner votre rôle</option>
                            <option value="etudiant" @selected(old('role') === 'etudiant')>Étudiant</option>
                            <option value="enseignant" @selected(old('role') === 'enseignant')>Enseignant</option>
                        </select>
                        @error('role')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="identifiant">Identifiant</label>
                        <input class="input" id="identifiant" name="identifiant" type="text" value="{{ old('identifiant') }}" placeholder="jp_dupont2024" required>
                        @error('identifiant')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Spécialité -->
            <div class="form-section">
                <h2 class="section-title">Spécialité <span style="color: var(--text-tertiary); font-weight: 400; text-transform: none;">— Optionnel</span></h2>

                <label for="specialite_selection">Domaine d'étude</label>
                <select class="select" id="specialite_selection" name="specialite_selection">
                    <option value="">À compléter ultérieurement</option>
                    @foreach($specialitesReference as $specialite)
                        <option value="{{ $specialite }}" @selected(old('specialite_selection') === $specialite)>{{ $specialite }}</option>
                    @endforeach
                    <option value="AUTRE" @selected(old('specialite_selection') === 'AUTRE')>Autre</option>
                </select>

                <div id="specialite-autre-field" style="display:none; margin-top: 1rem;">
                    <label for="specialite_autre">Précisez votre spécialité</label>
                    <input class="input" id="specialite_autre" name="specialite_autre" type="text" value="{{ old('specialite_autre') }}" placeholder="Ex: Scientométrie">
                    <div class="info-box" style="margin-top: 0.75rem; margin-bottom: 0;">
                        Les spécialités personnalisées permettent l'accès au catalogue et aux téléchargements, mais pas la publication.
                    </div>
                </div>

                <div class="info-box">
                    <strong>ℹ️ Conseil :</strong> Vous pouvez compléter votre profil à tout moment. Les spécialités de référence ouvrent plus de fonctionnalités.
                </div>
            </div>

            <!-- Photo de profil -->
            <div class="form-section">
                <h2 class="section-title">Photo de profil</h2>

                <div class="camera-section">
                    <div>
                        <label for="photo">Importer une photo</label>
                        <input class="input" id="photo" name="photo" type="file" accept="image/*" style="padding: 0.6rem;">
                    </div>
                    <div class="camera-button">
                        <button class="btn btn-secondary" type="button" id="start-camera" style="width: 100%;">
                            📷 Ouvrir caméra
                        </button>
                        <button class="btn btn-accent" type="button" id="capture-photo" style="display:none; width: 100%; margin-top: 0.5rem;">
                            ✓ Capturer
                        </button>
                    </div>
                </div>

                <div class="camera-preview">
                    <video id="camera-preview" autoplay playsinline style="display:none;"></video>
                    <canvas id="camera-canvas" style="display:none;"></canvas>
                    <img id="photo-preview" alt="Aperçu" style="display:none;">
                </div>

                <input type="hidden" name="camera_photo" id="camera_photo" value="{{ old('camera_photo') }}">
            </div>

            <!-- Sécurité -->
            <div class="form-section">
                <h2 class="section-title">Sécurité</h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label for="password">Mot de passe</label>
                        <input class="input" id="password" name="password" type="password" placeholder="••••••••" required>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation">Confirmer le mot de passe</label>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="info-box">
                    <strong>🔐 Conseil :</strong> Utilisez un mot de passe d'au moins 8 caractères incluant lettres, chiffres et caractères spéciaux.
                </div>
            </div>

            <!-- Actions -->
            <button class="btn btn-primary submit-button" type="submit">
                Créer mon compte
                <span style="font-size: 1.1em;">→</span>
            </button>

            <div class="register-footer">
                <p>Vous avez déjà un compte ?</p>
                <a href="{{ route('login') }}">Se connecter ici</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const specialiteSelection = document.getElementById('specialite_selection');
    const specialiteAutreField = document.getElementById('specialite-autre-field');
    const photoInput = document.getElementById('photo');
    const hiddenCameraPhoto = document.getElementById('camera_photo');
    const startCameraButton = document.getElementById('start-camera');
    const capturePhotoButton = document.getElementById('capture-photo');
    const video = document.getElementById('camera-preview');
    const canvas = document.getElementById('camera-canvas');
    const preview = document.getElementById('photo-preview');
    let mediaStream = null;

    function syncSpecialiteFields() {
        specialiteAutreField.style.display = specialiteSelection.value === 'AUTRE' ? 'block' : 'none';
    }

    function showPreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (event) => {
            preview.src = event.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    async function startCamera() {
        try {
            mediaStream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = mediaStream;
            video.style.display = 'block';
            capturePhotoButton.style.display = 'inline-flex';
            startCameraButton.textContent = '✕ Fermer caméra';
        } catch (error) {
            alert('Impossible d\'accéder à la caméra sur cet appareil.');
        }
    }

    function stopCamera() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
            mediaStream = null;
        }
    }

    function captureFromVideo() {
        if (!video.srcObject) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        const dataUrl = canvas.toDataURL('image/png');
        hiddenCameraPhoto.value = dataUrl;
        preview.src = dataUrl;
        preview.style.display = 'block';
        stopCamera();
        video.style.display = 'none';
        capturePhotoButton.style.display = 'none';
        startCameraButton.textContent = '📷 Ouvrir caméra';
    }

    specialiteSelection.addEventListener('change', syncSpecialiteFields);
    photoInput.addEventListener('change', (event) => {
        const [file] = event.target.files;
        hiddenCameraPhoto.value = '';
        showPreview(file);
    });
    startCameraButton.addEventListener('click', startCamera);
    capturePhotoButton.addEventListener('click', captureFromVideo);
    window.addEventListener('beforeunload', stopCamera);
    syncSpecialiteFields();
</script>
@endpush
@endsection
