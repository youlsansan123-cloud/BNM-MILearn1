<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'resource_id',
        'downloaded_at',
        'ip_address',
        'was_offline',
    ];

    protected $casts = [
        'downloaded_at' => 'datetime',
        'was_offline' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }
}
