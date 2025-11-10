<?php

use Illuminate\Support\Facades\Route;

// Inicio (Dashboard)
Route::get('/', function () {
    return redirect()->route('web.dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('web.dashboard');

// Plantillas
Route::get('/plantillas', function () {
    $plantillas = [
        ['id' => 1, 'nombre' => 'HVAC Genérico', 'dispositivos' => 12],
        ['id' => 2, 'nombre' => 'Sensor Industrial', 'dispositivos' => 8],
    ];
    return view('plantillas.index', compact('plantillas'));
})->name('web.plantillas.index');

Route::get('/plantillas/create', function () {
    return view('plantillas.create');
})->name('web.plantillas.create');

Route::get('/plantillas/{id}', function ($id) {
    $plantilla = [
        'id' => $id,
        'nombre' => $id == 1 ? 'HVAC Genérico' : 'Sensor Industrial',
    ];
    return view('plantillas.show', compact('plantilla'));
})->whereNumber('id')->name('web.plantillas.show');

// Dispositivos
Route::get('/dispositivos', function () {
    $dispositivos = [
        ['id' => 101, 'nombre' => 'Device-001', 'plantilla' => 'HVAC Genérico', 'estado' => 'Conectado'],
        ['id' => 102, 'nombre' => 'Device-002', 'plantilla' => 'HVAC Genérico', 'estado' => 'Conectado'],
        ['id' => 201, 'nombre' => 'Sensor-Alpha', 'plantilla' => 'Sensor Industrial', 'estado' => 'Desconectado'],
    ];
    return view('dispositivos.index', compact('dispositivos'));
})->name('web.dispositivos.index');

// Crear dispositivo (vista web)
Route::get('/dispositivos/create', function () {
    return view('dispositivos.create');
})->name('web.dispositivos.create');

// Detalle de dispositivo (vista web)
Route::get('/dispositivos/{id}', function ($id) {
    $dispositivo = [ 'id' => (int) $id ];
    return view('dispositivos.show', compact('dispositivo'));
})->whereNumber('id')->name('web.dispositivos.show');



// Explorador de datos
Route::get('/explorador', function () {
    return view('explorador.index');
})->name('web.explorador.index');

// Paneles
Route::get('/paneles', function () {
    $paneles = [
        ['nombre' => 'Operaciones HVAC', 'widgets' => 5],
        ['nombre' => 'Producción Industrial', 'widgets' => 7],
    ];
    return view('paneles.index', compact('paneles'));
})->name('web.paneles.index');
