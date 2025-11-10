<?php

namespace App\Http\Controllers;

use App\Models\{Dispositivo, DatoTelemetria};
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;
use App\Services\RuleEngine;

class IngestController extends Controller
{
    // Ingesta REST directa
    public function rest(Request $request)
    {
        // Soporta identificador (string) o deviceId/dispositivo_id (int)
        $hasIdentificador = $request->filled('identificador');
        $deviceId = $request->input('deviceId') ?? $request->input('dispositivo_id');

        $rules = [
            'metric_key' => 'required|string',
            'value' => 'required',
            'recorded_at' => 'nullable|date',
            'payload' => 'nullable|array',
        ];
        if ($hasIdentificador) {
            $rules['identificador'] = 'required|string';
        } else {
            $rules['deviceId'] = 'required_without:identificador|integer';
        }

        $data = $request->validate($rules);

        $device = $hasIdentificador
            ? Dispositivo::where('identificador', $data['identificador'])->firstOrFail()
            : Dispositivo::where('id', $deviceId)->firstOrFail();

        $row = DatoTelemetria::create([
            'dispositivo_id' => $device->id,
            'metric_key' => $data['metric_key'],
            'value' => is_array($data['value']) ? json_encode($data['value']) : (string) $data['value'],
            'recorded_at' => isset($data['recorded_at']) ? Carbon::parse($data['recorded_at']) : now(),
            'payload' => $data['payload'] ?? null,
        ]);

        // Evaluar reglas de la plantilla y anexar alertas al payload
        $alerts = RuleEngine::evaluate($device->plantilla, $data['metric_key'], $data['value']);
        if (!empty($alerts)) {
            $payload = $row->payload ?? [];
            if (!is_array($payload)) { $payload = []; }
            $payload['alerts'] = $alerts;
            $row->payload = $payload;
            $row->save();
        }

        return response()->json($row, Response::HTTP_CREATED);
    }

    // Puentes MQTT y AMQP: estos métodos reciben mensajes adaptados por un bridge externo
    public function mqtt(Request $request)
    {
        return $this->rest($request);
    }

    public function amqp(Request $request)
    {
        return $this->rest($request);
    }
}