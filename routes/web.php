<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', [ResourceController::class, 'index'])->name('home');
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{resource}', [ResourceController::class, 'show'])->name('resources.show');

// Auth
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::get('/register', [LoginController::class, 'showRegister'])->name('register.form');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [LoginController::class, 'register'])->name('register');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Étudiant
Route::middleware(['auth', 'role:etudiant|enseignant|administrateur'])->prefix('etudiant')->group(function () {
    Route::get('/dashboard', fn() => view('etudiant.dashboard'))->name('etudiant.dashboard');
    Route::get('/my-resources', [ResourceController::class, 'myResources'])->name('resources.my');
    Route::get('/resources/create', [ResourceController::class, 'create'])->name('etudiant.resources.create');
    Route::post('/resources', [ResourceController::class, 'store'])->name('etudiant.resources.store');
    Route::post('/resources/{resource}/annotate', [ResourceController::class, 'annotate'])->name('resources.annotate');
    Route::get('/resources/{resource}/download', [ResourceController::class, 'download'])->name('resources.download');
});

// Enseignant
Route::middleware(['auth', 'role:enseignant|administrateur'])->prefix('enseignant')->group(function () {
    Route::get('/dashboard', fn() => view('enseignant.dashboard'))->name('enseignant.dashboard');
    Route::get('/resources/create', [ResourceController::class, 'create'])->name('resources.create');
    Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');
});

// Administrateur
Route::middleware(['auth', 'role:administrateur'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/pending', [AdminController::class, 'pendingResources'])->name('admin.pending');
    Route::post('/resources/{resource}/validate', [AdminController::class, 'validateResource'])->name('admin.validate');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('admin.toggle-user');
    Route::get('/modules', [AdminController::class, 'modules'])->name('admin.modules');
    Route::post('/modules', [AdminController::class, 'storeModule'])->name('admin.modules.store');
});
