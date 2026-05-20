<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annotation extends Model
{
    protected $fillable = ['user_id', 'resource_id', 'page', 'contenu', 'position', 'type'];
    protected $casts = ['position' => 'array'];

    public function user() { return $this->belongsTo(User::class); }
    public function resource() { return $this->belongsTo(Resource::class); }
}