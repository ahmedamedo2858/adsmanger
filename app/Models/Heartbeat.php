<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Heartbeat extends Model
{
    use HasFactory;

    protected $fillable = [
        'screen_id',
        'pinged_at',
        'meta',
    ];

    protected $casts = [
        'pinged_at' => 'datetime',
        'meta' => 'array',
    ];

    public function screen(): BelongsTo
    {
        return $this->belongsTo(Screen::class);
    }
}
