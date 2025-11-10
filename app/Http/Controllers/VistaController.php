<?php

namespace App\Http\Controllers;

use App\Models\{Vista, Plantilla};
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VistaController extends Controller
{
    public function index(Plantilla $plantilla)
    {
        return $plantilla->vistas()->paginate(50);
    }

    public function store(Request $request, Plantilla $plantilla)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'config' => 'nullable|array',
        ]);
        $vista = $plantilla->vistas()->create($data);
        return response()->json($vista, Response::HTTP_CREATED);
    }

    public function show(Vista $vista)
    {
        return $vista;
    }

    public function update(Request $request, Vista $vista)
    {
        $vista->update($request->validate([
            'nombre' => 'sometimes|string',
            'config' => 'nullable|array',
        ]));
        return $vista->refresh();
    }

    public function destroy(Vista $vista)
    {
        $vista->delete();
        return response()->noContent();
    }
}