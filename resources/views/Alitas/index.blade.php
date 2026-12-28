@extends('layouts.app')

@section('content')

@php
    $totalAlitas   = $alitas->count();
    $totalCats     = $alitas->pluck('categoria')->unique()->count();
    $precioPromedio = $totalAlitas > 0 ? $alitas->avg('precio') : 0;
    $porCategoria  = $alitas->groupBy('categoria');
@endphp

<div x-data="{
        mostrarModalEliminar: false,
        formAccion: '',
        nombreEliminar: '',
        busqueda: ''
     }"
     class="space-y-6">

    {{-- ── ENCABEZADO ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Gestión de Alitas</h1>
            <p class="text-sm text-gray-500 mt-0.5">Administra las órdenes y precios del menú de alitas</p>
        </div>
        <a href="{{ route('alitas.create') }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-black text-sm px-5 py-2.5 rounded-xl shadow-sm transition-all hover:shadow-md active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Añadir Alita
        </a>
    </div>

    {{-- ── ALERTAS ── --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-semibold">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── STATS ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total Alitas</p>
                <p class="text-3xl font-black text-gray-900 mt-1">{{ $totalAlitas }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8.5 2 5.5 4.5 5 8c-.3 2 .5 4 2 5.5V18c0 1.1.9 2 2 2h6c1.1 0 2-.9 2-2v-4.5C18.5 12 19.3 10 19 8c-.5-3.5-3.5-6-7-6zm-1 15v-2h2v2h-2z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Categorías</p>
                <p class="text-3xl font-black text-gray-900 mt-1">{{ $totalCats }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Precio Promedio</p>
                <p class="text-3xl font-black text-gray-900 mt-1">${{ number_format($precioPromedio, 0) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ── BUSCADOR ── --}}
    <div class="relative">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input x-model="busqueda" type="text" placeholder="Buscar por nombre de orden o categoría..."
               class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent shadow-sm transition-all">
    </div>

    {{-- ── LISTADO POR CATEGORÍA ── --}}
    @if($alitas->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-orange-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-orange-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8.5 2 5.5 4.5 5 8c-.3 2 .5 4 2 5.5V18c0 1.1.9 2 2 2h6c1.1 0 2-.9 2-2v-4.5C18.5 12 19.3 10 19 8c-.5-3.5-3.5-6-7-6z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-semibold">No hay alitas registradas</p>
            <p class="text-gray-400 text-sm mt-1">Agrega la primera orden para comenzar</p>
        </div>
    @else
        @foreach($porCategoria as $categoria => $items)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
             x-show="busqueda === '' || '{{ strtolower($categoria) }}'.includes(busqueda.toLowerCase()) || {{ json_encode($items->pluck('orden')->map(fn($o) => strtolower($o))->toArray()) }}.some(n => n.includes(busqueda.toLowerCase()))">

            {{-- Header de categoría --}}
            <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50 bg-gray-50/60">
                <div class="w-8 h-8 rounded-lg bg-amber-400 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-black text-gray-900 uppercase tracking-wide text-sm">{{ $categoria }}</p>
                    <p class="text-[11px] text-gray-400 font-medium">{{ $items->count() }} {{ $items->count() === 1 ? 'orden' : 'órdenes' }}</p>
                </div>
            </div>

            {{-- Cards de alitas --}}
            <div class="divide-y divide-gray-50">
                @foreach($items as $alita)
                <div class="flex items-center justify-between px-6 py-4 hover:bg-amber-50/40 transition-colors group"
                     x-show="busqueda === '' || '{{ strtolower($alita->orden) }}'.includes(busqueda.toLowerCase()) || '{{ strtolower($alita->categoria) }}'.includes(busqueda.toLowerCase())">

                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center shrink-0 text-lg">
                            🍗
                        </div>
                        <div class="min-w-0">
                            <p class="font-black text-gray-900 text-sm uppercase tracking-tight leading-tight">{{ $alita->orden }}</p>
                            <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-700 border border-amber-200">
                                {{ $alita->categoria }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 shrink-0">
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Precio</p>
                            <p class="text-lg font-black text-green-600">${{ number_format($alita->precio, 2) }}</p>
                        </div>

                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('alitas.edit', $alita->id_alis) }}"
                               class="w-9 h-9 rounded-xl bg-blue-50 hover:bg-blue-100 flex items-center justify-center transition-colors" title="Editar">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <button type="button"
                                    @click="formAccion = '{{ route('alitas.destroy', $alita->id_alis) }}'; nombreEliminar = '{{ addslashes($alita->orden) }}'; mostrarModalEliminar = true"
                                    class="w-9 h-9 rounded-xl bg-red-50 hover:bg-red-100 flex items-center justify-center transition-colors" title="Eliminar">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    @endif

    {{-- ── MODAL ELIMINAR ── --}}
    <div x-show="mostrarModalEliminar" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center"
             @click.away="mostrarModalEliminar = false"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="w-14 h-14 rounded-2xl bg-red-50 mx-auto flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-black text-gray-900 mb-1 tracking-tight">¿Eliminar esta orden?</h3>
            <p class="text-gray-500 text-sm mb-1 font-semibold" x-text="nombreEliminar"></p>
            <p class="text-gray-400 text-xs mb-6">Esta acción no se puede deshacer.</p>
            <div class="flex gap-3">
                <button @click="mostrarModalEliminar = false" type="button"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-xl transition-colors text-sm">
                    Cancelar
                </button>
                <form :action="formAccion" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition-colors text-sm shadow-sm">
                        Sí, Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
