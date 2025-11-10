<?php

namespace App\Http\Controllers;

use App\Models\Plantilla;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlantillaController extends Controller
{
    public function index()
    {
        return Plantilla::with(['telemetrias','propiedades','comandos','reglas','vistas'])->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'connection_type' => 'nullable|string',
            'connection_config' => 'nullable|array',
        ]);
        $plantilla = Plantilla::create($data);
        return response()->json($plantilla, Response::HTTP_CREATED);
    }

    public function show(Plantilla $plantilla)
    {
        return $plantilla->load(['telemetrias','propiedades','comandos','reglas','vistas']);
    }

    public function update(Request $request, Plantilla $plantilla)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string',
            'descripcion' => 'nullable|string',
            'connection_type' => 'nullable|string',
            'connection_config' => 'nullable|array',
        ]);
        $plantilla->update($data);
        return $plantilla->refresh();
    }

    public function destroy(Plantilla $plantilla)
    {
        $plantilla->delete();
        return response()->noContent();
    }
}