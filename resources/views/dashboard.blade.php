@extends('layout')

@section('title', 'Inicio')
@section('header', 'Dashboard')
@section('subheader', 'Resumen de tu aplicación IoT')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white border rounded-lg p-5">
        <div class="text-sm text-gray-500">Dispositivos activos</div>
        <div class="mt-2 text-3xl font-semibold">42</div>
        <div class="mt-3 text-xs text-gray-500">Última actualización: hace 2 min</div>
    </div>
    <div class="bg-white border rounded-lg p-5">
        <div class="text-sm text-gray-500">Telemetrías por minuto</div>
        <div class="mt-2 text-3xl font-semibold">3.2k</div>
        <div class="mt-3 text-xs text-gray-500">Promedio de los últimos 60 minutos</div>
    </div>
    <div class="bg-white border rounded-lg p-5">
        <div class="text-sm text-gray-500">Alertas activas</div>
        <div class="mt-2 text-3xl font-semibold">7</div>
        <div class="mt-3 text-xs text-gray-500">Reglas disparadas recientemente</div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white border rounded-lg p-5">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold">Actividad reciente</h2>
            <a href="#" class="text-sm text-brand-600">Ver todo</a>
        </div>
        <ul class="mt-4 space-y-3 text-sm">
            <li class="flex items-center justify-between">
                <span>Device-001 reportó temperatura</span>
                <span class="text-gray-500">hace 1 min</span>
            </li>
            <li class="flex items-center justify-between">
                <span>Regla "Alta temperatura" disparada</span>
                <span class="text-gray-500">hace 5 min</span>
            </li>
            <li class="flex items-center justify-between">
                <span>Se añadió nueva vista a Plantilla HVAC</span>
                <span class="text-gray-500">hace 12 min</span>
            </li>
        </ul>
    </div>
    <div class="bg-white border rounded-lg p-5">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold">Estado de conectividad</h2>
            <a href="#" class="text-sm text-brand-600">Ver detalles</a>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div class="p-4 border rounded-md">
                <div class="text-gray-500">Conectados</div>
                <div class="mt-1 text-2xl font-semibold">38</div>
            </div>
            <div class="p-4 border rounded-md">
                <div class="text-gray-500">Desconectados</div>
                <div class="mt-1 text-2xl font-semibold">4</div>
            </div>
        </div>
    </div>
</div>
@endsection