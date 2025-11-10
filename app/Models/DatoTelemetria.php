<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatoTelemetria extends Model
{
    use HasFactory;

    protected $fillable = [
        'dispositivo_id', 'metric_key', 'value', 'recorded_at', 'payload'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'payload' => 'array',
    ];

    public function dispositivo(): BelongsTo { return $this->belongsTo(Dispositivo::class); }
}