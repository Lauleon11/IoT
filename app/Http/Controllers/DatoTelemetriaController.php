<?php

namespace App\Http\Controllers;

use App\Models\{DatoTelemetria, Dispositivo};
use Illuminate\Http\Request;

class DatoTelemetriaController extends Controller
{
    public function index(Request $request, Dispositivo $dispositivo)
    {
        $query = $dispositivo->datos()->orderBy('recorded_at', 'desc');
        if ($request->filled('metric')) {
            $query->where('metric_key', $request->input('metric'));
        }
        if ($request->filled('desde')) {
            $query->where('recorded_at', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->where('recorded_at', '<=', $request->input('hasta'));
        }
        return $query->paginate(100);
    }

    public function latest(Request $request, Dispositivo $dispositivo)
    {
        $metric = $request->query('metric');
        if ($metric) {
            $row = $dispositivo->datos()->where('metric_key', $metric)
                ->orderBy('recorded_at', 'desc')->first();
            return response()->json($row);
        }
        // Si no se especifica métrica, devolver últimos por métrica (muestra única por métrica)
        $rows = $dispositivo->datos()->orderBy('recorded_at', 'desc')->limit(200)->get();
        $unique = $rows->unique('metric_key')->values();
        return response()->json($unique);
    }
}