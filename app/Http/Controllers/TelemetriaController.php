<?php

namespace App\Http\Controllers;

use App\Models\{Telemetria, Plantilla};
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TelemetriaController extends Controller
{
    public function index(Plantilla $plantilla)
    {
        return $plantilla->telemetrias()->paginate(50);
    }

    public function store(Request $request, Plantilla $plantilla)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'clave' => 'required|string',
            'tipo' => 'required|string',
            'unidad' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'min' => 'nullable|numeric',
            'max' => 'nullable|numeric',
            'frecuencia' => 'nullable|integer',
        ]);
        $telemetria = $plantilla->telemetrias()->create($data);
        return response()->json($telemetria, Response::HTTP_CREATED);
    }

    public function show(Telemetria $telemetria)
    {
        return $telemetria;
    }

    public function update(Request $request, Telemetria $telemetria)
    {
        $telemetria->update($request->validate([
            'nombre' => 'sometimes|string',
            'clave' => 'sometimes|string',
            'tipo' => 'sometimes|string',
            'unidad' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'min' => 'nullable|numeric',
            'max' => 'nullable|numeric',
            'frecuencia' => 'nullable|integer',
        ]));
        return $telemetria->refresh();
    }

    public function destroy(Telemetria $telemetria)
    {
        $telemetria->delete();
        return response()->noContent();
    }
}