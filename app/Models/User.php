<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    public const SPECIALITES_REFERENCE = [
        'ACTUARIAT',
        'MIAGE',
        'MECANIQUE',
        'MATHEMATIQUES',
        'INFORMATIQUE',
    ];

    protected $fillable = ['nom', 'prenom', 'email', 'password', 'role', 'identifiant', 'specialite', 'photo_path', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'is_active' => 'boolean'];

    public function resources() { return $this->hasMany(Resource::class, 'auteur_id'); }
    public function annotations() { return $this->hasMany(Annotation::class); }
    public function downloads() { return $this->hasMany(DownloadLog::class); }
    public function modules() { return $this->hasMany(Module::class, 'responsable_id'); }

    public function isAdmin() { return $this->role === 'administrateur'; }
    public function isEnseignant() { return $this->role === 'enseignant'; }
    public function isEtudiant() { return $this->role === 'etudiant'; }
    public function fullName() { return $this->prenom . ' ' . $this->nom; }
    public function photoUrl() { return $this->photo_path ? asset('storage/'.$this->photo_path) : 'https://placehold.co/160x160?text=Photo'; }
    public function hasSpecialiteReference() { return in_array(mb_strtoupper((string) $this->specialite), self::SPECIALITES_REFERENCE, true); }
    public function canPublishResources()
    {
        // Admins can always publish
        if ($this->isAdmin()) {
            return true;
        }

        // Users without specialite cannot publish
        if (!$this->specialite) {
            return false;
        }

        // Etudiants can publish if they have any specialite
        if ($this->isEtudiant()) {
            return true;
        }

        // Enseignants can only publish if they have a specialite in the reference list
        if ($this->isEnseignant()) {
            return $this->hasSpecialiteReference();
        }

        return false;
    }

    public function hasLimitedCatalogueAccess()
    {
        return ! $this->isAdmin() && $this->isEnseignant() && ! $this->hasSpecialiteReference();
    }
}
