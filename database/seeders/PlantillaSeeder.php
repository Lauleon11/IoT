<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Plantilla, Telemetria, Propiedad, Comando, Regla, Vista};

class PlantillaSeeder extends Seeder
{
    public function run(): void
    {
        $hvac = Plantilla::create([
            'nombre' => 'HVAC',
            'descripcion' => 'Sistema de climatización',
            'connection_type' => 'mqtt',
            'connection_config' => [
                'host' => 'broker.local', 'topic_base' => 'iot/hvac', 'qos' => 1
            ],
        ]);

        Telemetria::insert([
            ['plantilla_id' => $hvac->id, 'nombre' => 'Temperatura', 'clave' => 'temperature', 'tipo' => 'number', 'unidad' => '°C', 'min' => 0, 'max' => 50],
            ['plantilla_id' => $hvac->id, 'nombre' => 'Humedad', 'clave' => 'humidity', 'tipo' => 'number', 'unidad' => '%', 'min' => 0, 'max' => 100],
        ]);

        Propiedad::create(['plantilla_id' => $hvac->id, 'nombre' => 'Ubicación', 'clave' => 'location', 'tipo' => 'string']);
        Comando::create(['plantilla_id' => $hvac->id, 'nombre' => 'Setpoint', 'clave' => 'set_setpoint', 'payload_schema' => ['temp' => 'number']]);
        Regla::create(['plantilla_id' => $hvac->id, 'nombre' => 'Alerta alta T°', 'condicion' => ['metric' => 'temperature', 'gt' => 40], 'accion' => ['type' => 'notify'], 'enabled' => true]);
        Vista::create(['plantilla_id' => $hvac->id, 'nombre' => 'Panel básico', 'config' => ['widgets' => ['temperature', 'humidity']]]);

        $ind = Plantilla::create([
            'nombre' => 'Industrial',
            'descripcion' => 'Línea de producción',
            'connection_type' => 'amqp',
            'connection_config' => [
                'host' => 'rabbitmq.local', 'queue' => 'iot.ind', 'exchange' => 'telemetry'
            ],
        ]);

        Telemetria::insert([
            ['plantilla_id' => $ind->id, 'nombre' => 'Vibración', 'clave' => 'vibration', 'tipo' => 'number', 'unidad' => 'mm/s', 'min' => 0, 'max' => 100],
            ['plantilla_id' => $ind->id, 'nombre' => 'Presión', 'clave' => 'pressure', 'tipo' => 'number', 'unidad' => 'bar', 'min' => 0, 'max' => 20],
        ]);
    }
}