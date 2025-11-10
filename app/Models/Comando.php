<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comando extends Model
{
    use HasFactory;

    protected $fillable = [
        'plantilla_id', 'nombre', 'clave', 'payload_schema'
    ];

    protected $casts = [
        'payload_schema' => 'array',
    ];

    public function plantilla(): BelongsTo { return $this->belongsTo(Plantilla::class); }
}