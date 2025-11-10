@extends('layout')

@section('title', 'Nueva plantilla')
@section('header', 'Crear plantilla de dispositivo')
@section('subheader', 'Define una plantilla base para tus dispositivos')

@section('content')
<div class="bg-white border rounded-lg p-6 max-w-3xl" x-data="{ tipo: 'MQTT' }">
    <form method="post" action="#">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="text-sm text-gray-700">Nombre de la plantilla</label>
                <input type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="Ej. HVAC Genérico" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm text-gray-700">Descripción</label>
                <textarea class="mt-1 w-full border rounded-md px-3 py-2 text-sm" rows="4" placeholder="Describe la plantilla"></textarea>
            </div>
            <div>
                <label class="text-sm text-gray-700">Tipo de conexión</label>
                <select x-model="tipo" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                    <option>MQTT</option>
                    <option>REST</option>
                    <option>AMQP</option>
                    <option>Python SDK</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-700">Endpoint/Host</label>
                <input type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="mqtt://broker.local:1883, https://api..." />
            </div>
            <template x-if="tipo === 'MQTT'">
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-700">Topic base</label>
                        <input type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="devices/{id}/telemetry" />
                    </div>
                    <div>
                        <label class="text-sm text-gray-700">QoS</label>
                        <select class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                            <option>0</option>
                            <option>1</option>
                            <option>2</option>
                        </select>
                    </div>
                </div>
            </template>
            <template x-if="tipo === 'REST'">
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-700">Ruta de telemetrías</label>
                        <input type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="/telemetry" />
                    </div>
                    <div>
                        <label class="text-sm text-gray-700">Auth (token)</label>
                        <input type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="Bearer ..." />
                    </div>
                </div>
            </template>
        </div>
        <div class="mt-6 flex gap-3">
            <button class="px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Guardar</button>
            <a href="{{ route('web.plantillas.index') }}" class="px-3 py-2 text-sm border rounded-md">Cancelar</a>
        </div>
    </form>
    <div class="mt-4 text-xs text-gray-500">Tras guardar, podrás configurar telemetrías, propiedades, comandos, reglas y vistas en la plantilla.</div>
</div>
@endsection