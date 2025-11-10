@extends('layout')

@section('title', 'Paneles')
@section('header', 'Paneles')
@section('subheader', 'Crea paneles personalizados con datos en tiempo real')

@section('content')
<div x-data="dashBuilder()" x-init="init()">
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-600">Crea paneles con gráficos de líneas y tarjetas de último dato.</div>
        <button @click="showBuilder = true" class="inline-flex items-center gap-2 px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Nuevo panel</button>
    </div>

    <!-- Constructor de panel -->
    <template x-if="showBuilder">
        <div class="mt-8 bg-white border rounded-lg p-6">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold">Constructor de panel</h3>
                <button @click="showBuilder = false" class="text-sm px-3 py-2 border rounded-md">Cerrar</button>
            </div>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                <div class="md:col-span-2">
                    <label class="text-xs text-gray-700">Nombre del panel</label>
                    <input x-model="panel.name" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="Operaciones HVAC" />
                </div>
                <div>
                    <label class="text-xs text-gray-700">Plantilla</label>
                    <select x-model.number="selectedPlantillaId" @change="onPlantillaChange()" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <template x-for="p in plantillas" :key="p.id">
                            <option :value="p.id" x-text="p.nombre"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Dispositivo</label>
                    <select x-model.number="newWidget.deviceId" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <template x-for="d in dispositivos" :key="d.id">
                            <option :value="d.id" x-text="d.nombre"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Tipo</label>
                    <select x-model="newWidget.type" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <option value="line">Gráfico de líneas</option>
                        <option value="card">Tarjeta último dato</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Telemetría</label>
                    <select x-model="newWidget.metric" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <template x-for="m in metricas" :key="m.clave">
                            <option :value="m.clave" x-text="m.nombre + ' (' + m.clave + ')' "></option>
                        </template>
                    </select>
                </div>
                <div>
                    <button @click="addWidget()" class="w-full px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Agregar widget</button>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <template x-for="(w, idx) in panel.widgets" :key="w.id">
                    <div class="border rounded-md p-4 bg-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium" x-text="labelFor(w)"></div>
                                <div class="text-xs text-gray-500">Dispositivo: <span x-text="deviceName(w.deviceId)"></span> • Métrica: <span x-text="w.metric"></span></div>
                            </div>
                            <button @click="removeWidget(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                        </div>
                        <div class="mt-3" x-show="w.type === 'line'">
                            <canvas :id="'chart_'+w.id" height="120"></canvas>
                        </div>
                        <div class="mt-3" x-show="w.type === 'card'">
                            <div class="text-2xl font-semibold" x-text="w.state?.latest?.value ?? '—'"></div>
                            <div class="text-xs text-gray-500" x-text="formatDate(w.state?.latest?.recorded_at)"></div>
                        </div>
                    </div>
                </template>
                <template x-if="panel.widgets.length === 0">
                    <div class="text-sm text-gray-500">Aún no hay widgets.</div>
                </template>
            </div>

            <div class="mt-6 flex gap-3">
                <button @click="savePanel()" class="px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Guardar panel (local)</button>
                <button @click="clearPanel()" class="px-3 py-2 text-sm border rounded-md">Limpiar</button>
            </div>
        </div>
    </template>

    <!-- Vista previa del panel activo -->
    <div class="mt-8">
        <h3 class="font-semibold">Panel activo</h3>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
            <template x-for="(w, idx) in panel.widgets" :key="'pv_'+w.id">
                <div class="border rounded-md p-4 bg-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium" x-text="labelFor(w)"></div>
                            <div class="text-xs text-gray-500">Dispositivo: <span x-text="deviceName(w.deviceId)"></span> • Métrica: <span x-text="w.metric"></span></div>
                        </div>
                        <button @click="removeWidget(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                    </div>
                    <div class="mt-3" x-show="w.type === 'line'">
                        <canvas :id="'pv_chart_'+w.id" height="120"></canvas>
                    </div>
                    <div class="mt-3" x-show="w.type === 'card'">
                        <div class="text-2xl font-semibold" x-text="w.state?.latest?.value ?? '—'"></div>
                        <div class="text-xs text-gray-500" x-text="formatDate(w.state?.latest?.recorded_at)"></div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
 <script>
function dashBuilder(){
    return {
        showBuilder: false,
        plantillas: [],
        selectedPlantillaId: null,
        dispositivos: [],
        metricas: [],
        panel: { name: '', widgets: [] },
        newWidget: { deviceId: null, type: 'line', metric: '' },
        timers: {},
        async init(){
            // Plantillas y primer conjunto
            const resP = await fetch('/api/plantillas');
            const dataP = await resP.json();
            this.plantillas = Array.isArray(dataP) ? dataP : (dataP.data || []);
            if(this.plantillas.length){
                this.selectedPlantillaId = this.plantillas[0].id;
                await this.onPlantillaChange();
            }
            // Cargar panel guardado en local
            const saved = localStorage.getItem('panel_activo');
            if(saved){
                try{ this.panel = JSON.parse(saved); await this.mountWidgets(); }catch{}
            }
        },
        async onPlantillaChange(){
            // Dispositivos de la plantilla
            const resD = await fetch('/api/dispositivos');
            const dataD = await resD.json();
            const allDevices = Array.isArray(dataD) ? dataD : (dataD.data || []);
            this.dispositivos = allDevices.filter(d => (d.plantilla_id || d.plantilla?.id) === this.selectedPlantillaId);
            this.newWidget.deviceId = this.dispositivos[0]?.id || null;
            // Métricas de la plantilla
            const resM = await fetch(`/api/plantillas/${this.selectedPlantillaId}/telemetrias`);
            const dataM = await resM.json();
            this.metricas = Array.isArray(dataM) ? dataM : (dataM.data || []);
            this.newWidget.metric = this.metricas[0]?.clave || '';
        },
        addWidget(){
            if(!this.newWidget.deviceId || !this.newWidget.metric) return;
            const id = Date.now() + '_' + Math.floor(Math.random()*1000);
            const widget = { id, deviceId: this.newWidget.deviceId, type: this.newWidget.type, metric: this.newWidget.metric, state: { chart: null, latest: null } };
            this.panel.widgets.push(widget);
            this.newWidget = { deviceId: this.dispositivos[0]?.id || null, type: 'line', metric: this.metricas[0]?.clave || '' };
            this.$nextTick(() => this.mountWidget(widget));
        },
        removeWidget(i){
            const w = this.panel.widgets[i];
            // Limpiar intervalos
            const t = this.timers[w.id]; if(t){ clearInterval(t); delete this.timers[w.id]; }
            this.panel.widgets.splice(i,1);
            this.savePanel();
        },
        labelFor(w){ return w.type === 'line' ? 'Gráfico de líneas' : 'Tarjeta último dato'; },
        deviceName(id){ return (this.dispositivos.find(d => d.id === id)?.nombre) || ('#'+id); },
        formatDate(iso){ try{ return iso ? new Date(iso).toLocaleString() : ''; }catch{ return ''; } },
        async mountWidgets(){ for(const w of this.panel.widgets){ await this.mountWidget(w); } },
        async mountWidget(w){
            if(w.type === 'line'){
                // Inicializar gráfico
                const canvasId = 'pv_chart_'+w.id;
                const ctx = document.getElementById(canvasId);
                if(!ctx) return;
                w.state.chart = new Chart(ctx, {
                     type: 'line',
                     data: { datasets: [{ label: `${this.deviceName(w.deviceId)} • ${w.metric}`, data: [], borderColor: '#2563eb', tension: 0.2, pointRadius: 0 }] },
                     options: { responsive: true, animation: false, scales: { x: { type: 'linear', ticks: { callback: (v) => new Date(v).toLocaleTimeString() } }, y: { beginAtZero: false } }, plugins: { legend: { position: 'bottom' } } }
                 });
                 // Cargar últimos 30 min
                 const hasta = new Date();
                 const desde = new Date(hasta.getTime() - 30*60*1000);
                 const qs = new URLSearchParams({ metric: w.metric, desde: desde.toISOString(), hasta: hasta.toISOString() });
                 const res = await fetch(`/api/dispositivos/${w.deviceId}/datos?`+qs.toString());
                 const data = await res.json();
                 const rows = Array.isArray(data) ? data : (data.data || []);
                 const points = rows.map(r => ({ x: new Date(r.recorded_at).getTime(), y: r.value }));
                 w.state.chart.data.datasets[0].data = points;
                 w.state.chart.update();
                 // Polling cada 5s para último dato
                 const timer = setInterval(async () => {
                     try{
                         const resL = await fetch(`/api/dispositivos/${w.deviceId}/ultimo?metric=${encodeURIComponent(w.metric)}`);
                         const last = await resL.json();
                         if(last && last.recorded_at){
                             const pt = { x: new Date(last.recorded_at).getTime(), y: last.value };
                             const ds = w.state.chart.data.datasets[0];
                             // Evitar duplicados
                             if(ds.data.length === 0 || ds.data[ds.data.length-1].x !== pt.x){
                                 ds.data.push(pt);
                                 // Mantener ventana de 30 min
                                 const cutoff = Date.now() - 30*60*1000;
                                 ds.data = ds.data.filter(p => p.x >= cutoff);
                                 w.state.chart.update();
                             }
                         }
                     }catch(e){ console.error('Polling chart error', e); }
                 }, 5000);
                this.timers[w.id] = timer;
            } else if(w.type === 'card'){
                // Polling último dato cada 5s
                const loadLatest = async () => {
                    try{
                        const res = await fetch(`/api/dispositivos/${w.deviceId}/ultimo?metric=${encodeURIComponent(w.metric)}`);
                        w.state.latest = await res.json();
                    }catch(e){ console.error('Polling card error', e); }
                };
                await loadLatest();
                const t = setInterval(loadLatest, 5000);
                this.timers[w.id] = t;
            }
            this.savePanel();
        },
        savePanel(){ try{ localStorage.setItem('panel_activo', JSON.stringify(this.panel)); }catch{} },
        clearPanel(){
            // Limpiar todos los timers
            Object.values(this.timers).forEach(t => clearInterval(t));
            this.timers = {};
            this.panel = { name: '', widgets: [] };
            this.savePanel();
        }
    };
}
</script>
@endsection