<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Regla extends Model
{
    use HasFactory;

    protected $fillable = [
        'plantilla_id', 'nombre', 'condicion', 'accion', 'enabled'
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'condicion' => 'array',
        'accion' => 'array',
    ];

    public function plantilla(): BelongsTo { return $this->belongsTo(Plantilla::class); }
}