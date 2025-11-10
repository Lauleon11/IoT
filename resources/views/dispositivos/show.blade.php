@extends('layout')

@section('title', 'Detalle de dispositivo')
@section('header', 'Dispositivo')
@section('subheader', 'Estado y telemetrías en vivo')

@section('content')
@php
    $deviceId = isset($dispositivo['id']) ? $dispositivo['id'] : null;
@endphp
<div x-data="deviceDetailPage({ id: {{ json_encode($deviceId) }} })" x-init="init()" class="space-y-6">
    <div class="bg-white border rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500">Identificador</div>
                <div class="text-lg font-semibold" x-text="device.identificador || '—'"></div>
                <div class="mt-2 text-sm text-gray-600">Plantilla: <span x-text="device.plantilla?.nombre || '—'"></span></div>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1 text-xs rounded-md" :class="device.estado === 'online' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-700 border'">
                    <span class="w-2 h-2 rounded-full mr-2" :class="device.estado === 'online' ? 'bg-green-600' : 'bg-gray-400'"></span>
                    <span x-text="device.estado || 'desconocido'"></span>
                </span>
            </div>
        </div>
    </div>

    <!-- Vistas heredadas -->
    <div class="bg-white border rounded-lg p-6" x-show="views.length > 0">
        <div class="flex items-center justify-between">
            <div class="font-semibold">Vistas heredadas</div>
            <div class="text-sm text-gray-600" x-show="loadingViews">Cargando vistas...</div>
        </div>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="(v, idx) in views" :key="idx">
                <div class="border rounded-md p-4">
                    <div class="text-sm font-medium" x-text="(v.type || v.config?.type) === 'table' ? 'Tabla' : 'Gráfico'"></div>
                    <div class="text-xs text-gray-500">Métrica: <span x-text="v.metric || v.config?.metric"></span></div>
                    <div class="mt-3 text-xs text-gray-500">[Placeholder de renderizado]</div>
                </div>
            </template>
            <template x-if="views.length === 0">
                <div class="text-sm text-gray-500">Sin vistas heredadas.</div>
            </template>
        </div>
    </div>

    <div class="bg-white border rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="text-sm text-gray-700">Métrica</label>
                <select x-model="selectedMetric" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                    <template x-for="m in metricas" :key="m.clave">
                        <option :value="m.clave" x-text="m.nombre + ' (' + m.clave + ')' "></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-700">Desde</label>
                <input x-model="desde" type="datetime-local" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="text-sm text-gray-700">Hasta</label>
                <input x-model="hasta" type="datetime-local" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" />
            </div>
            <div class="md:col-span-3">
                <button @click="consultar" class="px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Actualizar</button>
            </div>
        </div>
    </div>

    <div class="bg-white border rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div class="font-semibold">Datos de <span x-text="selectedMetric || '—'"></span></div>
            <div class="text-sm text-gray-600" x-show="loading">Consultando datos...</div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left border-b">
                        <th class="px-3 py-2">Fecha</th>
                        <th class="px-3 py-2">Valor</th>
                        <th class="px-3 py-2">Payload</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="r in resultados" :key="r.id">
                        <tr class="border-b">
                            <td class="px-3 py-1" x-text="formatDate(r.recorded_at)"></td>
                            <td class="px-3 py-1" x-text="r.value"></td>
                            <td class="px-3 py-1"><pre class="text-xs" x-text="JSON.stringify(r.payload)"></pre></td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <template x-if="!loading && resultados.length === 0">
                <div class="text-sm text-gray-500">Sin resultados.</div>
            </template>
        </div>
    </div>

    <div>
        <a href="{{ route('web.dispositivos.index') }}" class="px-3 py-2 text-sm border rounded-md">Volver</a>
    </div>
</div>

<script>
function deviceDetailPage({ id }){
    return {
        id: id || null,
        device: {},
        metricas: [],
        selectedMetric: '',
        desde: '',
        hasta: '',
        resultados: [],
        views: [],
        loading: false,
        loadingViews: false,
        async init(){
            if(!this.id){
                const parts = window.location.pathname.split('/');
                this.id = Number(parts[parts.length - 1]);
            }
            await this.cargarDispositivo();
            await this.cargarMetricas();
            await this.cargarVistas();
            await this.consultar();
        },
        async cargarDispositivo(){
            try{
                const res = await fetch(`/api/dispositivos/${this.id}`);

                const data = await res.json();
                this.device = data.data || data;
            }catch(e){ console.error('Error cargando dispositivo', e); }
        },
        async cargarMetricas(){
            try{
                const plantillaId = this.device.plantilla_id || this.device.plantilla?.id;
                if(!plantillaId) return;
                const res = await fetch(`/api/plantillas/${plantillaId}/telemetrias`);
                const data = await res.json();
                this.metricas = Array.isArray(data) ? data : (data.data || []);
                this.selectedMetric = this.metricas[0]?.clave || '';
            }catch(e){ console.error('Error cargando métricas', e); }
        },
        async cargarVistas(){
            try{
                this.loadingViews = true;
                const cfg = this.device.config || {};
                const plantVistas = (this.device.plantilla && this.device.plantilla.vistas) ? this.device.plantilla.vistas : [];
                const inherited = Array.isArray(cfg.vistas) ? cfg.vistas : plantVistas;
                this.views = inherited.map(v => ({ type: v.type || v.config?.type || 'chart', metric: v.metric || v.config?.metric || (v.config?.widgets?.[0] || ''), config: v.config || v }));
            }catch(e){ console.error('Error cargando vistas', e); }
            finally{ this.loadingViews = false; }
        },
        async consultar(){
            try{
                this.loading = true;
                const params = new URLSearchParams();
                if(this.selectedMetric) params.append('metric', this.selectedMetric);
                if(this.desde) params.append('desde', this.desde);
                if(this.hasta) params.append('hasta', this.hasta);
                const res = await fetch(`/api/dispositivos/${this.id}/datos?` + params.toString());
                const data = await res.json();
                this.resultados = Array.isArray(data) ? data : (data.data || []);
            }catch(e){ console.error('Error consultando datos', e); }
            finally{ this.loading = false; }
        },
        formatDate(iso){ try{ return new Date(iso).toLocaleString(); }catch{ return iso; } }
    }
}
</script>
@endsection