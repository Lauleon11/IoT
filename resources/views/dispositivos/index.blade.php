@extends('layout')

@section('title', 'Dispositivos')
@section('header', 'Dispositivos')
@section('subheader', 'Lista de dispositivos registrados en tu aplicación')

@section('content')
<div x-data="devicesPage()" x-init="load()" class="">
    <div class="flex items-center justify-between">
        <form @submit.prevent class="flex-1 max-w-md">
            <input x-model="query" type="text" placeholder="Buscar dispositivo..." class="w-full border rounded-md px-3 py-2 text-sm" />
        </form>
        <a href="{{ route('web.dispositivos.create') }}" class="ml-4 inline-flex items-center gap-2 px-3 py-2 text-sm border rounded-md">Agregar dispositivo</a>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <template x-for="d in filtered" :key="d.id">
            <a :href="`/dispositivos/${d.id}`" class="bg-white border rounded-lg p-5 hover:shadow-sm">
                <div class="text-sm text-gray-500" x-text="d.plantilla?.nombre || 'Sin plantilla'"></div>
                <div class="mt-1 font-semibold" x-text="d.nombre"></div>
                <div class="mt-3 text-xs text-gray-500">ID: <span x-text="d.identificador"></span></div>
                <div class="mt-1 text-xs" :class="d.estado === 'online' ? 'text-green-600' : 'text-gray-500'">Estado: <span x-text="d.estado || 'desconocido'"></span></div>
            </a>
        </template>

        <template x-if="filtered.length === 0">
            <div class="col-span-full text-sm text-gray-500">No hay dispositivos aún.</div>
        </template>
    </div>
</div>

<script>
function devicesPage(){
    return {
        items: [],
        query: '',
        get filtered(){
            const q = this.query.toLowerCase();
            return this.items.filter(d => !q || (d.nombre?.toLowerCase().includes(q) || d.identificador?.toLowerCase().includes(q)));
        },
        async load(){
            try{
                const res = await fetch('/api/dispositivos');
                const data = await res.json();
                // Laravel apiResource returns { data: [...] } if Resources; otherwise [...]
                this.items = Array.isArray(data) ? data : (data.data || []);
            }catch(e){
                console.error('Error cargando dispositivos', e);
            }
        }
    }
}
</script>
@endsection