<?php

namespace App\Http\Controllers;

use App\Models\{Comando, Plantilla};
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ComandoController extends Controller
{
    public function index(Plantilla $plantilla)
    {
        return $plantilla->comandos()->paginate(50);
    }

    public function store(Request $request, Plantilla $plantilla)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'clave' => 'required|string',
            'payload_schema' => 'nullable|array',
        ]);
        $comando = $plantilla->comandos()->create($data);
        return response()->json($comando, Response::HTTP_CREATED);
    }

    public function show(Comando $comando)
    {
        return $comando;
    }

    public function update(Request $request, Comando $comando)
    {
        $comando->update($request->validate([
            'nombre' => 'sometimes|string',
            'clave' => 'sometimes|string',
            'payload_schema' => 'nullable|array',
        ]));
        return $comando->refresh();
    }

    public function destroy(Comando $comando)
    {
        $comando->delete();
        return response()->noContent();
    }
}