<?php

namespace App\Http\Controllers;

use App\Models\{Regla, Plantilla};
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReglaController extends Controller
{
    public function index(Plantilla $plantilla)
    {
        return $plantilla->reglas()->paginate(50);
    }

    public function store(Request $request, Plantilla $plantilla)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'condicion' => 'nullable|array',
            'accion' => 'nullable|array',
            'enabled' => 'boolean',
        ]);
        $regla = $plantilla->reglas()->create($data);
        return response()->json($regla, Response::HTTP_CREATED);
    }

    public function show(Regla $regla)
    {
        return $regla;
    }

    public function update(Request $request, Regla $regla)
    {
        $regla->update($request->validate([
            'nombre' => 'sometimes|string',
            'condicion' => 'nullable|array',
            'accion' => 'nullable|array',
            'enabled' => 'boolean',
        ]));
        return $regla->refresh();
    }

    public function destroy(Regla $regla)
    {
        $regla->delete();
        return response()->noContent();
    }
}