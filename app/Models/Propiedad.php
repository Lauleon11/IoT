<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Propiedad extends Model
{
    use HasFactory;

    protected $table = 'propiedades';

    protected $fillable = [
        'plantilla_id', 'nombre', 'clave', 'tipo', 'valor_por_defecto'
    ];

    protected $casts = [
        'valor_por_defecto' => 'array',
    ];

    public function plantilla(): BelongsTo { return $this->belongsTo(Plantilla::class); }
}