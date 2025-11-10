@extends('layout')

@section('title', 'Plantillas')
@section('header', 'Plantillas de dispositivo')
@section('subheader', 'Crea y gestiona plantillas para tus dispositivos')

@section('content')
<div x-data="plantillasPage()" x-init="load()" class="">
    <div class="flex items-center justify-between">
        <form @submit.prevent class="flex-1 max-w-md">
            <input x-model="query" type="text" placeholder="Buscar plantilla..." class="w-full border rounded-md px-3 py-2 text-sm" />
        </form>
        <a href="{{ route('web.plantillas.create') }}" class="ml-4 inline-flex items-center gap-2 px-3 py-2 text-sm bg-brand-600 text-white rounded-md hover:bg-brand-700">Nueva plantilla</a>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <template x-for="p in filtered" :key="p.id">
            <a :href="`/plantillas/${p.id}`" class="bg-white border rounded-lg p-5 hover:shadow-sm">
                <div class="text-sm text-gray-500">Plantilla</div>
                <div class="mt-1 font-semibold" x-text="p.nombre"></div>
                <div class="mt-3 text-xs text-gray-500">Conexión: <span x-text="p.connection_type || '—'"></span></div>
            </a>
        </template>
        <template x-if="filtered.length === 0">
            <div class="col-span-full text-sm text-gray-500">No hay plantillas aún. Crea la primera.</div>
        </template>
    </div>
</div>

<script>
function plantillasPage(){
    return {
        items: [],
        query: '',
        get filtered(){
            const q = this.query.toLowerCase();
            return this.items.filter(p => !q || (p.nombre?.toLowerCase().includes(q)));
        },
        async load(){
            try{
                const res = await fetch('/api/plantillas');
                const data = await res.json();
                this.items = Array.isArray(data) ? data : (data.data || []);
            }catch(e){ console.error('Error cargando plantillas', e); }
        }
    }
}
</script>
@endsection