<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dispositivo extends Model
{
    use HasFactory;

    protected $fillable = [
        'plantilla_id', 'nombre', 'identificador', 'tipo', 'estado', 'config'
    ];

    protected $casts = [
        'config' => 'array',
    ];

    protected static function booted(): void
    {
        static::created(function (Dispositivo $device) {
            // Heredar vistas de la plantilla al dispositivo
            $plantilla = $device->plantilla()->with('vistas')->first();
            if (!$plantilla) { return; }
            $views = $plantilla->vistas->map(function ($v) {
                return [
                    'nombre' => $v->nombre,
                    'config' => $v->config,
                ];
            })->values()->all();
            $config = $device->config ?? [];
            $config['vistas'] = $views;
            // Evitar recursión de events usando updateQuietly si disponible
            if (method_exists($device, 'updateQuietly')) {
                $device->updateQuietly(['config' => $config]);
            } else {
                $device->update(['config' => $config]);
            }
        });
    }

    public function plantilla(): BelongsTo { return $this->belongsTo(Plantilla::class); }
    public function datos(): HasMany { return $this->hasMany(DatoTelemetria::class); }
}