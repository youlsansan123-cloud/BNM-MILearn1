<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register', [
            'specialitesReference' => User::SPECIALITES_REFERENCE,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(match (auth()->user()->role) {
                'administrateur' => '/admin/dashboard',
                'enseignant' => '/enseignant/dashboard',
                default => '/etudiant/dashboard',
            });
        }

        return back()->withErrors(['email' => 'Identifiants incorrects'])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:etudiant,enseignant',
            'identifiant' => 'required|string|max:255|unique:users,identifiant',
            'specialite_selection' => 'nullable|string|in:ACTUARIAT,MIAGE,MECANIQUE,MATHEMATIQUES,INFORMATIQUE,AUTRE',
            'specialite_autre' => 'required_if:specialite_selection,AUTRE|nullable|string|max:255',
            'photo' => 'nullable|image|max:5120',
            'camera_photo' => 'nullable|string',
        ]);

        if ($validated['specialite_selection']) {
            $validated['specialite'] = $validated['specialite_selection'] === 'AUTRE'
                ? $validated['specialite_autre']
                : $validated['specialite_selection'];
        }

        if ($request->filled('camera_photo')) {
            $validated['photo_path'] = $this->storeCameraPhoto($request->input('camera_photo'));
        } elseif ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('users', 'public');
        }

        unset($validated['photo'], $validated['camera_photo'], $validated['specialite_selection'], $validated['specialite_autre']);
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        Auth::login($user);

        return redirect()->intended(match ($user->role) {
            'enseignant' => route('enseignant.dashboard'),
            default => route('etudiant.dashboard'),
        });
    }

    protected function storeCameraPhoto(string $dataUrl): string
    {
        if (! preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
            abort(422, 'Format de photo invalide.');
        }

        $extension = strtolower($matches[1]);
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (! in_array($extension, $allowedExtensions, true)) {
            abort(422, 'Type de photo non supporte.');
        }

        $binary = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);

        if ($binary === false) {
            abort(422, 'Photo camera invalide.');
        }

        $path = 'users/'.uniqid('camera_', true).'.'.$extension;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
