<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{DatoTelemetria, Dispositivo};
use Carbon\Carbon;

class DatoTelemetriaSeeder extends Seeder
{
    public function run(): void
    {
        $device = Dispositivo::first();
        if (!$device) return;
        $now = Carbon::now();
        $rows = [];
        for ($i=0; $i<20; $i++) {
            $rows[] = [
                'dispositivo_id' => $device->id,
                'metric_key' => 'temperature',
                'value' => (string) (20 + rand(0, 100)/10),
                'recorded_at' => $now->copy()->subMinutes(20-$i),
                'payload' => json_encode(['unit' => '°C']),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DatoTelemetria::insert($rows);
    }
}