<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Dispositivo, Plantilla};

class DispositivoSeeder extends Seeder
{
    public function run(): void
    {
        $hvac = Plantilla::where('nombre','HVAC')->first();
        $ind = Plantilla::where('nombre','Industrial')->first();

        // Usar create para disparar eventos y heredar vistas
        Dispositivo::create(['plantilla_id' => $hvac->id, 'nombre' => 'HVAC-001', 'identificador' => 'hvac-001', 'tipo' => 'simulado', 'estado' => 'activo']);
        Dispositivo::create(['plantilla_id' => $hvac->id, 'nombre' => 'HVAC-002', 'identificador' => 'hvac-002', 'tipo' => 'real', 'estado' => 'activo']);
        Dispositivo::create(['plantilla_id' => $ind->id, 'nombre' => 'PLC-01', 'identificador' => 'plc-01', 'tipo' => 'real', 'estado' => 'activo']);
    }
}