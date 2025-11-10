<?php

namespace App\Jobs;

use App\Models\{Dispositivo, DatoTelemetria};
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class SimularTelemetriasJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Obtener dispositivos simulados activos
        $devices = Dispositivo::with(['plantilla.telemetrias'])
            ->where('tipo', 'simulado')
            ->where('estado', 'activo')
            ->get();

        $now = Carbon::now();

        foreach ($devices as $device) {
            $telemetrias = $device->plantilla?->telemetrias ?? collect();
            foreach ($telemetrias as $t) {
                $value = $this->generateValue($t->tipo, $t->min, $t->max);
                DatoTelemetria::create([
                    'dispositivo_id' => $device->id,
                    'metric_key' => $t->clave,
                    'value' => is_bool($value) ? ($value ? '1' : '0') : (string)$value,
                    'recorded_at' => $now,
                    'payload' => [
                        'simulado' => true,
                        'unidad' => $t->unidad,
                    ],
                ]);
            }
        }
    }

    private function generateValue(?string $tipo, $min, $max)
    {
        $tipo = $tipo ?: 'number';
        if ($tipo === 'number') {
            $min = is_numeric($min) ? (float)$min : 0.0;
            $max = is_numeric($max) ? (float)$max : 100.0;
            if ($max < $min) { [$min, $max] = [$max, $min]; }
            // número con 2 decimales
            $val = $min + mt_rand() / mt_getrandmax() * ($max - $min);
            return round($val, 2);
        }
        if ($tipo === 'bool') {
            return (bool)random_int(0, 1);
        }
        // string: genera texto corto
        $strings = ['ok', 'warn', 'error', 'idle', 'running'];
        return $strings[array_rand($strings)];
    }
}