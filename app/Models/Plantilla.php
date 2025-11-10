<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plantilla extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'descripcion', 'connection_type', 'connection_config',
    ];

    protected $casts = [
        'connection_config' => 'array',
    ];

    public function telemetrias(): HasMany { return $this->hasMany(Telemetria::class); }
    public function propiedades(): HasMany { return $this->hasMany(Propiedad::class); }
    public function comandos(): HasMany { return $this->hasMany(Comando::class); }
    public function reglas(): HasMany { return $this->hasMany(Regla::class); }
    public function vistas(): HasMany { return $this->hasMany(Vista::class); }
    public function dispositivos(): HasMany { return $this->hasMany(Dispositivo::class); }
}