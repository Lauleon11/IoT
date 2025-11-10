<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Telemetria extends Model
{
    use HasFactory;

    protected $fillable = [
        'plantilla_id', 'nombre', 'clave', 'tipo', 'unidad', 'min', 'max', 'frecuencia', 'descripcion'
    ];

    protected $casts = [
        'min' => 'float',
        'max' => 'float',
    ];

    public function plantilla(): BelongsTo { return $this->belongsTo(Plantilla::class); }
}