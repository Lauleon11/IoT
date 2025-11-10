<?php

namespace App\Http\Controllers;

use App\Models\{Dispositivo, Plantilla};
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DispositivoController extends Controller
{
    public function index()
    {
        return Dispositivo::with('plantilla')->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plantilla_id' => 'required|exists:plantillas,id',
            'nombre' => 'required|string',
            'identificador' => 'required|string|unique:dispositivos,identificador',
            'tipo' => 'required|string|in:real,simulado',
            'estado' => 'nullable|string',
            'config' => 'nullable|array',
        ]);
        $device = Dispositivo::create($data);
        return response()->json($device, Response::HTTP_CREATED);
    }

    public function show(Dispositivo $dispositivo)
    {
        return $dispositivo->load('plantilla');
    }

    public function update(Request $request, Dispositivo $dispositivo)
    {
        $data = $request->validate([
            'plantilla_id' => 'sometimes|exists:plantillas,id',
            'nombre' => 'sometimes|string',
            'identificador' => 'sometimes|string|unique:dispositivos,identificador,' . $dispositivo->id,
            'tipo' => 'sometimes|string|in:real,simulado',
            'estado' => 'nullable|string',
            'config' => 'nullable|array',
        ]);
        $dispositivo->update($data);
        return $dispositivo->refresh();
    }

    public function destroy(Dispositivo $dispositivo)
    {
        $dispositivo->delete();
        return response()->noContent();
    }
}