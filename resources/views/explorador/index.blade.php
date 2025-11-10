@extends('layout')

@section('title', 'Explorador de datos')
@section('header', 'Explorador de datos')
@section('subheader', 'Consulta y visualiza telemetrías históricas por plantilla, dispositivos y métricas')

@section('content')
<div x-data="explorerPage()" x-init="init()" class="bg-white border rounded-lg p-6">
    <form @submit.prevent="consultar" class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <div class="md:col-span-2">
            <label class="text-sm text-gray-700">Plantilla</label>
            <select x-model.number="selectedPlantillaId" @change="onPlantillaChange()" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                <template x-for="p in plantillas" :key="p.id">
                    <option :value="p.id" x-text="p.nombre"></option>
                </template>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="text-sm text-gray-700">Dispositivos</label>
            <div class="mt-1 border rounded-md px-3 py-2 max-h-36 overflow-y-auto">
                <template x-for="d in dispositivos" :key="d.id">
                    <label class="block text-sm">
                        <input type="checkbox" :value="d.id" @change="toggleDevice(d.id, $event.target.checked)" :checked="selectedDeviceIds.includes(d.id)" class="mr-2" />
                        <span x-text="d.nombre"></span>
                    </label>
                </template>
            </div>
        </div>
        <div class="md:col-span-2">
            <label class="text-sm text-gray-700">Métricas</label>
            <div class="mt-1 border rounded-md px-3 py-2 max-h-36 overflow-y-auto">
                <template x-for="m in metricas" :key="m.clave">
                    <label class="block text-sm">
                        <input type="checkbox" :value="m.clave" @change="toggleMetric(m.clave, $event.target.checked)" :checked="selectedMetricKeys.includes(m.clave)" class="mr-2" />
                        <span x-text="m.nombre + ' (' + m.clave + ')' "></span>
                    </label>
                </template>
            </div>
        </div>
        <div>
            <label class="text-sm text-gray-700">Desde</label>
            <input x-model="desde" type="datetime-local" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="text-sm text-gray-700">Hasta</label>
            <input x-model="hasta" type="datetime-local" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" />
        </div>
        <div class="md:col-span-6">
            <button class="px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Consultar</button>
        </div>
    </form>

    <div class="mt-6">
        <div class="text-sm text-gray-600" x-show="loading">Consultando datos...</div>
        <div class="grid grid-cols-1 gap-4">
            <canvas id="explorerChart" height="120"></canvas>
        </div>
        <template x-if="!loading && seriesCount === 0">
            <div class="text-sm text-gray-500 mt-4">Sin resultados.</div>
        </template>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
 <script>
function explorerPage(){
    return {
        plantillas: [],
        selectedPlantillaId: null,
        dispositivos: [],
        selectedDeviceIds: [],
        metricas: [],
        selectedMetricKeys: [],
        desde: '',
        hasta: '',
        loading: false,
        chart: null,
        seriesCount: 0,
        async init(){
            // Cargar plantillas
            const resP = await fetch('/api/plantillas');
            const dataP = await resP.json();
            this.plantillas = Array.isArray(dataP) ? dataP : (dataP.data || []);
            if(this.plantillas.length){
                this.selectedPlantillaId = this.plantillas[0].id;
                await this.onPlantillaChange();
            }
            this.setupChart();
        },
        async onPlantillaChange(){
            // Cargar dispositivos filtrados por plantilla
            const resD = await fetch('/api/dispositivos');
            const dataD = await resD.json();
            const allDevices = Array.isArray(dataD) ? dataD : (dataD.data || []);
            this.dispositivos = allDevices.filter(d => (d.plantilla_id || d.plantilla?.id) === this.selectedPlantillaId);
            this.selectedDeviceIds = this.dispositivos.slice(0, Math.min(3, this.dispositivos.length)).map(d => d.id);

            // Cargar métricas de la plantilla
            const resM = await fetch(`/api/plantillas/${this.selectedPlantillaId}/telemetrias`);
            const dataM = await resM.json();
            this.metricas = Array.isArray(dataM) ? dataM : (dataM.data || []);
            this.selectedMetricKeys = this.metricas.slice(0, Math.min(3, this.metricas.length)).map(m => m.clave);
        },
        toggleDevice(id, checked){
            if(checked){ if(!this.selectedDeviceIds.includes(id)) this.selectedDeviceIds.push(id); }
            else{ this.selectedDeviceIds = this.selectedDeviceIds.filter(v => v !== id); }
        },
        toggleMetric(key, checked){
            if(checked){ if(!this.selectedMetricKeys.includes(key)) this.selectedMetricKeys.push(key); }
            else{ this.selectedMetricKeys = this.selectedMetricKeys.filter(v => v !== key); }
        },
        setupChart(){
            const ctx = document.getElementById('explorerChart');
            this.chart = new Chart(ctx, {
                type: 'line',
                data: { datasets: [] },
                options: {
                    responsive: true,
                    animation: false,
                    scales: {
                        x: { type: 'linear', ticks: { callback: (v) => new Date(v).toLocaleTimeString() } },
                        y: { beginAtZero: false }
                    },
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        },
        palette(i){
            const colors = ['#2563eb','#16a34a','#dc2626','#f59e0b','#7c3aed','#0ea5e9','#10b981','#ef4444'];
            return colors[i % colors.length];
        },
        async consultar(){
            if(this.selectedDeviceIds.length === 0 || this.selectedMetricKeys.length === 0){ return; }
            try{
                this.loading = true;
                const params = new URLSearchParams();
                params.append('dispositivos', this.selectedDeviceIds.join(','));
                params.append('metricas', this.selectedMetricKeys.join(','));
                if(this.desde) params.append('desde', this.desde);
                if(this.hasta) params.append('hasta', this.hasta);
                const res = await fetch('/api/explorar/datos?' + params.toString());
                const data = await res.json();
                const series = data.series || [];
                this.seriesCount = series.length;
                // Construir datasets
                const datasets = series.map((s, idx) => ({
                    label: `${s.device_name} • ${s.metric_key}`,
                    data: (s.points || []).map(p => ({ x: new Date(p.t).getTime(), y: p.y })),
                    borderColor: this.palette(idx),
                    tension: 0.2,
                    pointRadius: 0
                }));
                this.chart.data.datasets = datasets;
                this.chart.update();
            }catch(e){ console.error('Error consultando series', e); }
            finally{ this.loading = false; }
        }
    }
}
</script>
@endsection