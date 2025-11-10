@extends('layout')

@section('title', 'Plantilla')
@section('header', $plantilla['nombre'] ?? 'Plantilla')
@section('subheader', 'Configura vistas, telemetrías, propiedades, comandos y reglas')

@section('content')
<div class="bg-white border rounded-lg" x-data="templateConfig()">
    <div class="border-b px-4">
        <nav class="flex gap-4 text-sm">
            <button @click="tab = 'vistas'" :class="tab === 'vistas' ? 'py-3 border-b-2 border-brand-600 text-brand-700' : 'py-3 text-gray-600 hover:text-gray-800'">Vistas</button>
            <button @click="tab = 'telemetrias'" :class="tab === 'telemetrias' ? 'py-3 border-b-2 border-brand-600 text-brand-700' : 'py-3 text-gray-600 hover:text-gray-800'">Telemetrías</button>
            <button @click="tab = 'propiedades'" :class="tab === 'propiedades' ? 'py-3 border-b-2 border-brand-600 text-brand-700' : 'py-3 text-gray-600 hover:text-gray-800'">Propiedades</button>
            <button @click="tab = 'comandos'" :class="tab === 'comandos' ? 'py-3 border-b-2 border-brand-600 text-brand-700' : 'py-3 text-gray-600 hover:text-gray-800'">Comandos</button>
            <button @click="tab = 'reglas'" :class="tab === 'reglas' ? 'py-3 border-b-2 border-brand-600 text-brand-700' : 'py-3 text-gray-600 hover:text-gray-800'">Reglas</button>
        </nav>
    </div>

    <!-- Vistas predeterminadas -->
    <div x-show="tab === 'vistas'" class="p-6">
        <h3 class="font-semibold">Vistas predeterminadas</h3>
        <p class="text-sm text-gray-500">Diseña vistas base (gráficos o tablas) para dispositivos de esta plantilla.</p>
        <div class="mt-4">
            <div class="flex items-center gap-3">
                <select x-model="newView.type" class="border rounded-md px-3 py-2 text-sm">
                    <option value="chart">Gráfico</option>
                    <option value="table">Tabla</option>
                </select>
                <select x-model="newView.metric" class="border rounded-md px-3 py-2 text-sm">
                    <template x-for="m in telemetrias" :key="m.name">
                        <option :value="m.name" x-text="m.name"></option>
                    </template>
                </select>
                <button @click="addView()" class="px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Agregar vista</button>
            </div>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="(v, idx) in vistas" :key="idx">
                    <div class="border rounded-md p-4">
                        <div class="text-sm font-medium" x-text="v.type === 'chart' ? 'Gráfico' : 'Tabla'"></div>
                        <div class="text-xs text-gray-500">Telemetría: <span x-text="v.metric"></span></div>
                        <div class="mt-3 flex gap-2">
                            <button @click="removeView(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                        </div>
                    </div>
                </template>
                <template x-if="vistas.length === 0">
                    <div class="text-sm text-gray-500">Sin vistas. Agrega la primera.</div>
                </template>
            </div>
        </div>
    </div>

    <!-- Telemetrías -->
    <div x-show="tab === 'telemetrias'" class="p-6">
        <h3 class="font-semibold">Telemetrías</h3>
        <p class="text-sm text-gray-500">Define métricas que reportarán los dispositivos.</p>
        <div class="mt-4 space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-2 items-end">
                <div>
                    <label class="text-xs text-gray-700">Nombre</label>
                    <input x-model="newTelemetry.name" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="temperature" />
                </div>
                <div>
                    <label class="text-xs text-gray-700">Tipo</label>
                    <select x-model="newTelemetry.type" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <option>Número</option>
                        <option>Texto</option>
                        <option>Booleano</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Unidad</label>
                    <input x-model="newTelemetry.unit" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="°C, %, rpm" />
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs text-gray-700">Descripción</label>
                    <input x-model="newTelemetry.desc" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="Temperatura ambiente" />
                </div>
                <div>
                    <button @click="addTelemetry()" class="w-full px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Agregar</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="(t, idx) in telemetrias" :key="t.name">
                    <div class="border rounded-md p-4 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium" x-text="t.name"></div>
                            <div class="text-xs text-gray-500" x-text="t.type + (t.unit ? ' • ' + t.unit : '')"></div>
                            <div class="text-xs text-gray-500" x-text="t.desc"></div>
                        </div>
                        <button @click="removeTelemetry(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                    </div>
                </template>
                <template x-if="telemetrias.length === 0">
                    <div class="text-sm text-gray-500">Sin telemetrías.</div>
                </template>
            </div>
        </div>
    </div>

    <!-- Propiedades -->
    <div x-show="tab === 'propiedades'" class="p-6">
        <h3 class="font-semibold">Propiedades</h3>
        <p class="text-sm text-gray-500">Atributos del dispositivo (configurables o de solo lectura).</p>
        <div class="mt-4 space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-2 items-end">
                <div>
                    <label class="text-xs text-gray-700">Nombre</label>
                    <input x-model="newProp.name" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="firmwareVersion" />
                </div>
                <div>
                    <label class="text-xs text-gray-700">Tipo</label>
                    <select x-model="newProp.type" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <option>Texto</option>
                        <option>Número</option>
                        <option>Booleano</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Unidad</label>
                    <input x-model="newProp.unit" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="—" />
                </div>
                <div>
                    <button @click="addProp()" class="w-full px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Agregar</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="(p, idx) in props" :key="p.name">
                    <div class="border rounded-md p-4 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium" x-text="p.name"></div>
                            <div class="text-xs text-gray-500" x-text="p.type + (p.unit ? ' • ' + p.unit : '')"></div>
                        </div>
                        <button @click="removeProp(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                    </div>
                </template>
                <template x-if="props.length === 0">
                    <div class="text-sm text-gray-500">Sin propiedades.</div>
                </template>
            </div>
        </div>
    </div>

    <!-- Comandos -->
    <div x-show="tab === 'comandos'" class="p-6">
        <h3 class="font-semibold">Comandos</h3>
        <p class="text-sm text-gray-500">Acciones que se pueden invocar en el dispositivo.</p>
        <div class="mt-4 space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-2 items-end">
                <div>
                    <label class="text-xs text-gray-700">Nombre</label>
                    <input x-model="newCmd.name" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="reboot" />
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs text-gray-700">Descripción</label>
                    <input x-model="newCmd.desc" type="text" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="Reiniciar dispositivo" />
                </div>
                <div>
                    <button @click="addCmd()" class="w-full px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Agregar</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="(c, idx) in cmds" :key="c.name">
                    <div class="border rounded-md p-4 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium" x-text="c.name"></div>
                            <div class="text-xs text-gray-500" x-text="c.desc"></div>
                        </div>
                        <button @click="removeCmd(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                    </div>
                </template>
                <template x-if="cmds.length === 0">
                    <div class="text-sm text-gray-500">Sin comandos.</div>
                </template>
            </div>
        </div>
    </div>

    <!-- Reglas -->
    <div x-show="tab === 'reglas'" class="p-6">
        <h3 class="font-semibold">Reglas</h3>
        <p class="text-sm text-gray-500">Crea condiciones y acciones: si telemetría X > valor Y, enviar alerta o ejecutar acción.</p>
        <div class="mt-4 space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-6 gap-2 items-end">
                <div class="md:col-span-2">
                    <label class="text-xs text-gray-700">Telemetría</label>
                    <select x-model="newRule.metric" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <template x-for="m in telemetrias" :key="m.name">
                            <option :value="m.name" x-text="m.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Operador</label>
                    <select x-model="newRule.op" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <option value=">">></option>
                        <option value=">=">>=</option>
                        <option value="<"><</option>
                        <option value="<="><=</option>
                        <option value="==">==</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-700">Valor</label>
                    <input x-model.number="newRule.value" type="number" step="any" class="mt-1 w-full border rounded-md px-3 py-2 text-sm" placeholder="30" />
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs text-gray-700">Acción</label>
                    <select x-model="newRule.action" class="mt-1 w-full border rounded-md px-3 py-2 text-sm">
                        <option value="alert">Enviar alerta</option>
                        <option value="command">Ejecutar comando</option>
                    </select>
                </div>
                <div>
                    <button @click="addRule()" class="w-full px-3 py-2 text-sm bg-brand-600 text-white rounded-md">Agregar</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="(r, idx) in rules" :key="idx">
                    <div class="border rounded-md p-4">
                        <div class="text-sm"><span x-text="r.metric"></span> <span x-text="r.op"></span> <span x-text="r.value"></span></div>
                        <div class="text-xs text-gray-500">Acción: <span x-text="r.action === 'alert' ? 'Enviar alerta' : 'Ejecutar comando'"></span></div>
                        <div class="mt-3">
                            <button @click="removeRule(idx)" class="text-xs px-2 py-1 border rounded-md">Eliminar</button>
                        </div>
                    </div>
                </template>
                <template x-if="rules.length === 0">
                    <div class="text-sm text-gray-500">Sin reglas.</div>
                </template>
            </div>
        </div>
    </div>
</div>

<div class="mt-6">
    <a href="{{ route('web.plantillas.index') }}" class="px-3 py-2 text-sm border rounded-md">Volver</a>
</div>

<script>
function templateConfig(){
    return {
        tab: 'vistas',
        telemetrias: [
            { name: 'temperature', type: 'Número', unit: '°C', desc: 'Temperatura ambiente' },
            { name: 'humidity', type: 'Número', unit: '%', desc: 'Humedad relativa' },
        ],
        newTelemetry: { name: '', type: 'Número', unit: '', desc: '' },
        addTelemetry(){ if(!this.newTelemetry.name) return; this.telemetrias.push({ ...this.newTelemetry }); this.newTelemetry = { name: '', type: 'Número', unit: '', desc: '' }; },
        removeTelemetry(i){ this.telemetrias.splice(i,1); },

        props: [],
        newProp: { name: '', type: 'Texto', unit: '' },
        addProp(){ if(!this.newProp.name) return; this.props.push({ ...this.newProp }); this.newProp = { name: '', type: 'Texto', unit: '' }; },
        removeProp(i){ this.props.splice(i,1); },

        cmds: [],
        newCmd: { name: '', desc: '' },
        addCmd(){ if(!this.newCmd.name) return; this.cmds.push({ ...this.newCmd }); this.newCmd = { name: '', desc: '' }; },
        removeCmd(i){ this.cmds.splice(i,1); },

        vistas: [],
        newView: { type: 'chart', metric: 'temperature' },
        addView(){ if(!this.newView.metric) return; this.vistas.push({ ...this.newView }); this.newView = { type: 'chart', metric: 'temperature' }; },
        removeView(i){ this.vistas.splice(i,1); },

        rules: [],
        newRule: { metric: 'temperature', op: '>', value: 30, action: 'alert' },
        addRule(){ if(!this.newRule.metric) return; this.rules.push({ ...this.newRule }); this.newRule = { metric: 'temperature', op: '>', value: 30, action: 'alert' }; },
        removeRule(i){ this.rules.splice(i,1); },
    };
}
</script>
@endsection