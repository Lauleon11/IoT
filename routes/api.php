<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    PlantillaController,
    TelemetriaController,
    PropiedadController,
    ComandoController,
    ReglaController,
    VistaController,
    DispositivoController,
    DatoTelemetriaController,
    IngestController,
    ExploradorController
};

Route::middleware('api')->group(function () {
    // Plantillas y recursos anidados
    Route::apiResource('plantillas', PlantillaController::class);
    Route::apiResource('plantillas.telemetrias', TelemetriaController::class)->shallow();
    Route::apiResource('plantillas.propiedades', PropiedadController::class)->shallow();
    Route::apiResource('plantillas.comandos', ComandoController::class)->shallow();
    Route::apiResource('plantillas.reglas', ReglaController::class)->shallow();
    Route::apiResource('plantillas.vistas', VistaController::class)->shallow();

    // Dispositivos y datos de telemetría
    Route::apiResource('dispositivos', DispositivoController::class);
    Route::get('dispositivos/{dispositivo}/datos', [DatoTelemetriaController::class, 'index']);
    Route::get('dispositivos/{dispositivo}/ultimo', [DatoTelemetriaController::class, 'latest']);

    // Explorador de datos
    Route::get('explorar/datos', [ExploradorController::class, 'series']);

    // Endpoint REST principal
    Route::post('telemetria', [IngestController::class, 'rest']);

    // Ingesta REST/MQTT/AMQP auxiliares
    Route::post('ingest/rest', [IngestController::class, 'rest']);
    Route::post('ingest/mqtt', [IngestController::class, 'mqtt']);
    Route::post('ingest/amqp', [IngestController::class, 'amqp']);
});