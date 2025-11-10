<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{DatoTelemetria, Dispositivo};

class ExploradorController extends Controller
{
    /**
     * Devuelve series agregadas por dispositivo y métrica para el rango solicitado.
     * Query params:
     * - dispositivos: coma-separado de IDs de dispositivos
     * - metricas: coma-separado de claves de métricas
     * - desde, hasta: ISO datetime (Y-m-d H:i:s o RFC3339)
     */
    public function series(Request $request)
    {
        $deviceIds = collect(explode(',', (string) $request->query('dispositivos', '')))
            ->filter()->map(fn($v) => (int) $v)->values()->all();
        $metricKeys = collect(explode(',', (string) $request->query('metricas', '')))
            ->filter()->values()->all();
        $desde = $request->query('desde');
        $hasta = $request->query('hasta');

        if (empty($deviceIds) || empty($metricKeys)) {
            return response()->json([
                'error' => 'Parámetros inválidos: se requieren dispositivos y métricas.'
            ], 422);
        }

        $query = DatoTelemetria::query()
            ->whereIn('dispositivo_id', $deviceIds)
            ->whereIn('metric_key', $metricKeys);
        if ($desde) { $query->where('recorded_at', '>=', $desde); }
        if ($hasta) { $query->where('recorded_at', '<=', $hasta); }
        $query->orderBy('recorded_at', 'asc');

        // Limitar para proteger al servidor
        $rows = $query->limit(10000)->get(['id','dispositivo_id','metric_key','value','recorded_at']);

        // Mapear nombres de dispositivos para etiquetas
        $devices = Dispositivo::whereIn('id', $deviceIds)->get(['id','nombre']);
        $deviceNames = $devices->pluck('nombre','id');

        $series = [];
        foreach ($rows as $row) {
            $key = $row->dispositivo_id . '|' . $row->metric_key;
            if (!isset($series[$key])) {
                $series[$key] = [
                    'device_id' => $row->dispositivo_id,
                    'device_name' => $deviceNames[$row->dispositivo_id] ?? (string)$row->dispositivo_id,
                    'metric_key' => $row->metric_key,
                    'points' => [],
                ];
            }
            $series[$key]['points'][] = [
                't' => $row->recorded_at,
                'y' => $row->value,
            ];
        }

        return response()->json([
            'series' => array_values($series),
            'count' => $rows->count(),
        ]);
    }
}