<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resource extends Model
{
    protected $fillable = [
        'titre', 'description', 'type', 'specialite', 'niveau', 'format', 'fichier_path',
        'taille', 'module_id', 'auteur_id', 'statut',
        'is_offline_available', 'tags'
    ];
    
    protected $casts = ['tags' => 'array', 'is_offline_available' => 'boolean'];

    public function auteur(): BelongsTo { return $this->belongsTo(User::class, 'auteur_id'); }
    public function module(): BelongsTo { return $this->belongsTo(Module::class); }
    public function annotations(): HasMany { return $this->hasMany(Annotation::class); }
    public function downloads(): HasMany { return $this->hasMany(DownloadLog::class); }

    public function scopePublie($query) { return $query->where('statut', 'publie'); }
    public function scopeEnAttente($query) { return $query->where('statut', 'en_attente'); }
    public function scopePourOffline($query) { return $query->where('is_offline_available', true); }
}
