@extends('layout')

@section('title', 'Nuevo dispositivo')
@section('header', 'Crear dispositivo')
@section('subheader', 'Basado en una plantilla, real o simulado')

@section('content')
<div class="bg-white border rounded-lg p-6 max-w-3xl" x-data="deviceCreate()">
    <form method="post" action="#">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="text-sm text-gray-700">Nombre del dispositivo</label>
                <input type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="Ej. Device-001" />
            </div>
            <div>
                <label class="text-sm text-gray-700">Plantilla</label>
                <select x-model="template" @change="onTemplateChange()" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                    <option value="HVAC">HVAC Genérico</option>
                    <option value="Industrial">Sensor Industrial</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-700">Tipo</label>
                <select x-model="type" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                    <option value="real">Real</option>
                    <option value="sim">Simulado</option>
                </select>
            </div>
        </div>

        <template x-if="type === 'sim'">
            <div class="mt-6">
                <h3 class="font-semibold">Rangos de simulación por telemetría</h3>
                <p class="text-sm text-gray-500">Define valores mínimo y máximo para cada telemetría.</p>
                <div class="mt-3 grid grid-cols-1 gap-3">
                    <template x-for="(t, idx) in simRanges" :key="t.name">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-2 items-end">
                            <div>
                                <label class="text-xs text-gray-700">Telemetría</label>
                                <input type="text" x-model="t.name" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" readonly />
                            </div>
                            <div>
                                <label class="text-xs text-gray-700">Mín.</label>
                                <input type="number" step="any" x-model.number="t.min" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" />
                            </div>
                            <div>
                                <label class="text-xs text-gray-700">Máx.</label>
                                <input type="number" step="any" x-model.number="t.max" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" />
                            </div>
                            <div>
                                <button @click.prevent="removeRange(idx)" class="w-full text-xs px-2 py-2 border rounded-md">Eliminar</button>
                            </div>
                        </div>
                    </template>
                    <template x-if="simRanges.length === 0">
                        <div class="text-sm text-gray-500">La plantilla seleccionada no tiene telemetrías predefinidas. Puedes agregarlas en la plantilla.</div>
                    </template>
                </div>
            </div>
        </template>

        <div class="mt-6 flex gap-3">
            <button class="px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Crear</button>
            <a href="{{ route('web.dispositivos.index') }}" class="ml-2 px-3 py-2 text-sm border rounded-md">Cancelar</a>
        </div>
    </form>
</div>

<script>
function deviceCreate(){
    return {
        template: 'HVAC',
        type: 'real',
        simRanges: [],
        onTemplateChange(){
            if(this.template === 'HVAC'){
                this.simRanges = [
                    { name: 'temperature', min: 20, max: 30 },
                    { name: 'humidity', min: 30, max: 60 },
                ];
            } else {
                this.simRanges = [
                    { name: 'vibration', min: 0, max: 5 },
                    { name: 'pressure', min: 1, max: 10 },
                ];
            }
        },
        removeRange(i){ this.simRanges.splice(i,1); },
    };
}
</script>
@endsection