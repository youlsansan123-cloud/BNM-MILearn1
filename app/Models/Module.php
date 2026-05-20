<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $fillable = ['code', 'intitule', 'description', 'niveau', 'responsable_id'];

    public function responsable(): BelongsTo { return $this->belongsTo(User::class, 'responsable_id'); }
    public function resources(): HasMany { return $this->hasMany(Resource::class); }
}