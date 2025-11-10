<?php

namespace App\Http\Controllers;

use App\Models\{Propiedad, Plantilla};
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PropiedadController extends Controller
{
    public function index(Plantilla $plantilla)
    {
        return $plantilla->propiedades()->paginate(50);
    }

    public function store(Request $request, Plantilla $plantilla)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'clave' => 'required|string',
            'tipo' => 'required|string',
            'valor_por_defecto' => 'nullable|array',
        ]);
        $propiedad = $plantilla->propiedades()->create($data);
        return response()->json($propiedad, Response::HTTP_CREATED);
    }

    public function show(Propiedad $propiedad)
    {
        return $propiedad;
    }

    public function update(Request $request, Propiedad $propiedad)
    {
        $propiedad->update($request->validate([
            'nombre' => 'sometimes|string',
            'clave' => 'sometimes|string',
            'tipo' => 'sometimes|string',
            'valor_por_defecto' => 'nullable|array',
        ]));
        return $propiedad->refresh();
    }

    public function destroy(Propiedad $propiedad)
    {
        $propiedad->delete();
        return response()->noContent();
    }
}