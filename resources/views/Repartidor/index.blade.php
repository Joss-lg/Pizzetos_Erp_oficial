@extends('layouts.app')

@section('title', 'Repartidor')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.1/dist/cdn.min.js" defer></script>
<style>
    [x-cloak] { display: none !important; }

    .app-dark .rep-card    { background: #131c2e; border-color: rgba(255,255,255,.07); }
    .app-dark .rep-title   { color: #f1f5f9; }
    .app-dark .rep-sub     { color: #94a3b8; }
    .app-dark .rep-select  { background: #1e293b; color: #f1f5f9; border-color: rgba(255,255,255,.12); }
    .app-dark .rep-select:focus { border-color: #fd7e14; outline: none; }
    .app-dark .rep-divider { border-color: rgba(255,255,255,.06); }
    .app-dark .stat-card   { background: #0f1929; border-color: rgba(255,255,255,.06); }
    .app-dark .rep-input   { background: #1e293b; color: #f1f5f9; border-color: rgba(255,255,255,.12); }

    html:not(.app-dark) .rep-card    { background: #fff; border-color: rgba(0,0,0,.08); }
    html:not(.app-dark) .rep-title   { color: #111827; }
    html:not(.app-dark) .rep-sub     { color: #6b7280; }
    html:not(.app-dark) .rep-select  { background: #fff; color: #111827; border-color: rgba(0,0,0,.15); }
    html:not(.app-dark) .rep-select:focus { border-color: #fd7e14; outline: none; }
    html:not(.app-dark) .rep-divider { border-color: rgba(0,0,0,.06); }
    html:not(.app-dark) .stat-card   { background: #f8fafc; border-color: rgba(0,0,0,.06); }
    html:not(.app-dark) .rep-input   { background: #fff; color: #111827; border-color: rgba(0,0,0,.15); }

    .status-bar-0 { background: linear-gradient(90deg, #64748b, #475569); }
    .status-bar-1 { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .status-bar-2 { background: linear-gradient(90deg, #fd7e14, #fbbf24); }
    .status-bar-3 { background: linear-gradient(90deg, #22c55e, #16a34a); }

    .rep-card { transition: box-shadow .2s, border-color .2s; }
    .rep-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,.18); }

    .time-urgent { color: #ef4444 !important; }
    .time-warn   { color: #f59e0b !important; }
</style>

<div x-data="repAdmin()" x-init="init()" class="p-4 md:p-6 max-w-7xl mx-auto">

    {{-- ── HEADER ── --}}
    <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-lg text-2xl shrink-0"
                 style="background: linear-gradient(135deg,#fd7e14,#ffc107);">🏍️</div>
            <div>
                <h1 class="text-2xl font-black rep-title tracking-tight leading-none">Repartidor</h1>
                <p class="text-[11px] rep-sub font-bold mt-0.5 uppercase tracking-widest">Domicilios del día</p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <div x-show="nuevos > 0" x-cloak x-transition
                 class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-500 text-white text-xs font-black animate-pulse shadow-lg">
                ¡+<span x-text="nuevos"></span> nuevo<span x-show="nuevos > 1">s</span>!
            </div>
            <button @click="refrescar()"
                    class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                    style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1);">
                <svg class="w-4 h-4 rep-sub" :class="cargando ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ── STAT CARDS ── --}}
    <div class="grid grid-cols-4 gap-3 mb-4">
        <button @click="filtroStatus = filtroStatus === 0 ? null : 0"
                class="stat-card border rounded-2xl p-3 text-center transition-all"
                :class="filtroStatus === 0 ? 'ring-2 ring-slate-400' : ''">
            <p class="text-2xl font-black rep-title" x-text="sinAsignar"></p>
            <p class="text-[10px] font-black uppercase tracking-widest mt-0.5" style="color:#64748b;">Sin asignar</p>
        </button>
        <button @click="filtroStatus = filtroStatus === 1 ? null : 1"
                class="stat-card border rounded-2xl p-3 text-center transition-all"
                :class="filtroStatus === 1 ? 'ring-2 ring-amber-500' : ''">
            <p class="text-2xl font-black" style="color:#f59e0b;" x-text="tomados"></p>
            <p class="text-[10px] font-black uppercase tracking-widest mt-0.5" style="color:#f59e0b80;">Tomados</p>
        </button>
        <button @click="filtroStatus = filtroStatus === 2 ? null : 2"
                class="stat-card border rounded-2xl p-3 text-center transition-all"
                :class="filtroStatus === 2 ? 'ring-2 ring-orange-500' : ''">
            <p class="text-2xl font-black" style="color:#fd7e14;" x-text="enCamino"></p>
            <p class="text-[10px] font-black uppercase tracking-widest mt-0.5" style="color:#fd7e1480;">En camino</p>
        </button>
        <button @click="filtroStatus = filtroStatus === 3 ? null : 3"
                class="stat-card border rounded-2xl p-3 text-center transition-all"
                :class="filtroStatus === 3 ? 'ring-2 ring-green-500' : ''">
            <p class="text-2xl font-black" style="color:#22c55e;" x-text="entregados"></p>
            <p class="text-[10px] font-black uppercase tracking-widest mt-0.5" style="color:#22c55e80;">Entregados</p>
        </button>
    </div>

    {{-- ── FILTROS ── --}}
    <div class="flex flex-wrap gap-2 mb-5">
        <div class="flex-1 min-w-[180px] relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 rep-sub pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input x-model="busqueda" type="text" placeholder="Buscar folio, cliente o teléfono..."
                   class="rep-input w-full pl-9 pr-3 py-2 text-sm font-semibold border rounded-xl focus:outline-none focus:border-[#fd7e14] transition-colors">
        </div>
        <select x-model="filtroRepartidor" class="rep-select text-xs font-bold border rounded-xl px-3 py-2 min-w-[140px]">
            <option value="">Todos los repartidores</option>
            <option value="sin">Sin asignar</option>
            @foreach($repartidores as $r)
                <option value="{{ $r->id_emp }}">{{ $r->nombre }}</option>
            @endforeach
        </select>
        <button x-show="busqueda || filtroStatus !== null || filtroRepartidor" x-cloak
                @click="busqueda=''; filtroStatus=null; filtroRepartidor=''"
                class="px-3 py-2 rounded-xl text-xs font-bold text-red-400 border border-red-400/30 hover:bg-red-400/10">
            Limpiar
        </button>
    </div>

    {{-- ── STATS POR REPARTIDOR ── --}}
    <template x-if="statsRepartidores.length > 0">
        <div class="mb-6">
            <button @click="statsAbiertas = !statsAbiertas"
                    class="w-full flex items-center justify-between gap-3 px-4 py-2.5 rounded-2xl border rep-divider transition-all mb-3"
                    style="background: rgba(255,255,255,.03);">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 rep-sub" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span class="font-black text-sm rep-title">Rendimiento del día</span>
                </div>
                <svg class="w-4 h-4 rep-sub transition-transform duration-300" :class="statsAbiertas ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="statsAbiertas" x-collapse>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                    <template x-for="s in statsRepartidores" :key="s.id_emp">
                        <div class="stat-card border rounded-xl p-3 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-[#fd7e14]/20 flex items-center justify-center text-sm font-black text-[#fd7e14] shrink-0"
                                 x-text="(s.nombre||'?')[0].toUpperCase()"></div>
                            <div class="flex-1 min-w-0">
                                <p class="font-black rep-title text-sm truncate" x-text="s.nombre"></p>
                                <div class="flex items-center gap-2 text-[10px] rep-sub font-bold mt-0.5">
                                    <span><span class="text-green-400" x-text="s.entregados"></span> entregados</span>
                                    <span class="opacity-40">·</span>
                                    <span><span class="text-[#fd7e14]" x-text="s.activos"></span> activos</span>
                                    <template x-if="s.min_promedio">
                                        <span><span class="opacity-40">·</span> <span class="rep-title" x-text="Math.round(s.min_promedio) + ' min'"></span></span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>

    {{-- Sin pedidos --}}
    <template x-if="pedidosFiltrados.length === 0 && pedidosHistorialFiltrados.length === 0 && pedidos.length === 0">
        <div class="text-center py-20 rep-sub">
            <div class="text-5xl mb-3">🏍️</div>
            <p class="font-bold">No hay domicilios registrados hoy</p>
        </div>
    </template>

    {{-- Con filtro activo pero sin resultados --}}
    <template x-if="pedidosFiltrados.length === 0 && pedidosHistorialFiltrados.length === 0 && pedidos.length > 0">
        <div class="text-center py-12 rep-sub">
            <div class="text-4xl mb-2">🔍</div>
            <p class="font-bold text-sm">Ningún pedido coincide con el filtro</p>
        </div>
    </template>

    {{-- ── GRID DE TARJETAS ACTIVAS ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <template x-for="p in pedidosFiltrados" :key="p.id_pdomicilio">
            <div class="rep-card rounded-2xl border overflow-hidden flex flex-col"
                 :class="p._nuevo ? 'ring-2 ring-[#fd7e14] shadow-[0_0_24px_rgba(253,126,20,.2)]' : ''">

                <div class="h-1" :class="`status-bar-${p.status_reparto}`"></div>

                <div class="p-4 flex flex-col gap-3 flex-1">

                    {{-- Folio + status + hora + tiempo transcurrido --}}
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-2xl font-black" style="color:#fd7e14;" x-text="'#' + p.id_venta"></span>
                            <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full"
                                  :class="{
                                    'bg-slate-500/15 text-slate-400': p.status_reparto == 0,
                                    'bg-amber-500/15 text-amber-400': p.status_reparto == 1,
                                    'bg-orange-500/15 text-orange-400': p.status_reparto == 2,
                                    'bg-green-500/15 text-green-400': p.status_reparto == 3,
                                  }"
                                  x-text="['Sin asignar','Tomado','En camino','Entregado'][p.status_reparto]">
                            </span>
                            <template x-if="p.items_count">
                                <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-[#fd7e14]/15 text-[#fd7e14]"
                                      x-text="p.items_count + ' ítem' + (p.items_count > 1 ? 's' : '')"></span>
                            </template>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[11px] rep-sub font-semibold block" x-text="formatHora(p.fecha_hora)"></span>
                            <template x-if="p.status_reparto < 3">
                                <span class="text-[10px] font-black" :class="tiempoClass(p)" x-text="tiempoTranscurrido(p)"></span>
                            </template>
                        </div>
                    </div>

                    {{-- Cliente + teléfono --}}
                    <div>
                        <p class="font-black rep-title text-base leading-tight" x-text="p.cliente || 'Cliente'"></p>
                        <a x-show="p.telefono" :href="'tel:' + p.telefono"
                           class="text-xs font-semibold mt-0.5 inline-flex items-center gap-1 hover:underline" style="color:#fd7e14;">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg>
                            <span x-text="p.telefono"></span>
                        </a>
                    </div>

                    {{-- Dirección + botón maps --}}
                    <div class="border-t rep-divider pt-3 text-xs rep-sub leading-relaxed flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <p class="font-bold rep-title" x-text="(p.calle||'') + (p.manzana ? ' Mza '+p.manzana : '') + (p.lote ? ' Lt '+p.lote : '')"></p>
                            <p x-text="p.colonia || ''"></p>
                            <p x-show="p.referencia" class="mt-1 italic opacity-70" x-text="'📍 ' + p.referencia"></p>
                        </div>
                        <a :href="mapsUrl(p)" target="_blank" rel="noopener"
                           class="w-8 h-8 rounded-lg bg-blue-500/15 hover:bg-blue-500/25 flex items-center justify-center shrink-0 transition-colors" title="Abrir en Maps">
                            <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5c-1.4 0-2.5-1.1-2.5-2.5s1.1-2.5 2.5-2.5 2.5 1.1 2.5 2.5-1.1 2.5-2.5 2.5z"/></svg>
                        </a>
                    </div>

                    {{-- Lista de productos (compacta) --}}
                    <template x-if="p.items && p.items.length > 0">
                        <div class="text-xs rep-sub space-y-0.5 border-t rep-divider pt-2">
                            <template x-for="(it, idx) in p.items" :key="idx">
                                <div class="flex gap-1.5">
                                    <span class="font-black shrink-0" style="color:#fd7e14;" x-text="it.cantidad + '×'"></span>
                                    <span class="rep-title font-semibold truncate" x-text="it.nombre"></span>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Comentarios --}}
                    <template x-if="p.comentarios">
                        <div class="text-xs rounded-lg px-2.5 py-1.5" style="background: rgba(253,126,20,.08); color:#fd7e14;">
                            💬 <span x-text="p.comentarios"></span>
                        </div>
                    </template>

                    {{-- Total + repartidor --}}
                    <div class="flex items-center justify-between border-t rep-divider pt-3">
                        <div x-show="p.repartidor_nombre" class="flex items-center gap-1.5 text-xs rep-sub">
                            <div class="w-5 h-5 rounded-full bg-[#fd7e14]/20 flex items-center justify-center text-[9px] font-black text-[#fd7e14]"
                                 x-text="(p.repartidor_nombre||'?')[0].toUpperCase()"></div>
                            <span x-text="p.repartidor_nombre"></span>
                        </div>
                        <div x-show="!p.repartidor_nombre" class="text-xs rep-sub opacity-50">Sin asignar</div>
                        <span class="font-black text-lg" style="color:#fd7e14;" x-text="'$'+Number(p.total).toFixed(2)"></span>
                    </div>

                    {{-- ── ACCIONES ── --}}
                    <div class="flex flex-col gap-2 mt-auto pt-1">

                        <template x-if="p.status_reparto == 0">
                            <div class="flex gap-2">
                                <select :value="selections[p.id_pdomicilio] || ''"
                                        @change="selections[p.id_pdomicilio] = $event.target.value"
                                        class="rep-select flex-1 text-xs font-bold border rounded-xl px-3 py-2.5 transition-colors">
                                    <option value="">— Repartidor —</option>
                                    <template x-for="r in repartidores" :key="r.id_emp">
                                        <option :value="r.id_emp" x-text="r.nombre"></option>
                                    </template>
                                </select>
                                <button @click="asignar(p)" :disabled="!selections[p.id_pdomicilio]"
                                        class="px-4 py-2.5 rounded-xl font-black text-xs uppercase tracking-wide transition-all disabled:opacity-30 text-white shrink-0"
                                        style="background: linear-gradient(135deg,#fd7e14,#fbbf24);">
                                    Asignar
                                </button>
                            </div>
                        </template>

                        <template x-if="p.status_reparto == 1">
                            <div class="flex gap-2">
                                <select :value="selections[p.id_pdomicilio] || ''"
                                        @change="selections[p.id_pdomicilio] = $event.target.value"
                                        class="rep-select flex-1 text-xs font-bold border rounded-xl px-3 py-2.5 transition-colors">
                                    <option value="">Reasignar...</option>
                                    <template x-for="r in repartidores" :key="r.id_emp">
                                        <option :value="r.id_emp" x-text="r.nombre"></option>
                                    </template>
                                </select>
                                <button @click="reasignar(p)" :disabled="!selections[p.id_pdomicilio]"
                                        class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm text-white shrink-0 transition-all disabled:opacity-30"
                                        style="background:#f59e0b;" title="Reasignar">↺</button>
                                <button @click="salir(p)"
                                        class="px-3 py-2 rounded-xl font-black text-xs text-white shrink-0 transition-all flex items-center gap-1"
                                        style="background: linear-gradient(135deg,#fd7e14,#e96b00);">
                                    🏍️ Camino
                                </button>
                            </div>
                        </template>

                        <template x-if="p.status_reparto == 2">
                            <div class="flex gap-2">
                                <select :value="selections[p.id_pdomicilio] || ''"
                                        @change="selections[p.id_pdomicilio] = $event.target.value"
                                        class="rep-select flex-1 text-xs font-bold border rounded-xl px-3 py-2.5 transition-colors">
                                    <option value="">Reasignar...</option>
                                    <template x-for="r in repartidores" :key="r.id_emp">
                                        <option :value="r.id_emp" x-text="r.nombre"></option>
                                    </template>
                                </select>
                                <button @click="reasignar(p)" :disabled="!selections[p.id_pdomicilio]"
                                        class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm text-white shrink-0 transition-all disabled:opacity-30"
                                        style="background:#f59e0b;" title="Reasignar">↺</button>
                                <button @click="entregar(p)"
                                        class="px-3 py-2 rounded-xl font-black text-xs text-white shrink-0 transition-all"
                                        style="background: linear-gradient(135deg,#22c55e,#16a34a);">
                                    ✓ Entregado
                                </button>
                            </div>
                        </template>

                        <template x-if="p.status_reparto == 3">
                            <div class="flex items-center justify-center gap-2 py-2 rounded-xl text-xs font-black"
                                 style="background: rgba(34,197,94,.1); color: #22c55e;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Entregado al cliente
                            </div>
                        </template>

                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- ── HISTORIAL DE ENTREGADOS ── --}}
    <template x-if="pedidosHistorialFiltrados.length > 0 && filtroStatus !== 0 && filtroStatus !== 1 && filtroStatus !== 2">
        <div class="mt-8">
            <button @click="historialAbierto = !historialAbierto"
                    class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-2xl border rep-divider transition-all mb-3"
                    style="background: rgba(255,255,255,.03);">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-xl bg-green-500/15 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="font-black text-sm rep-title">Historial de entregados</span>
                    <span class="text-xs font-black px-2 py-0.5 rounded-full bg-green-500/15 text-green-400"
                          x-text="pedidosHistorialFiltrados.length"></span>
                </div>
                <svg class="w-4 h-4 rep-sub transition-transform duration-300"
                     :class="historialAbierto ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="historialAbierto" x-collapse>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <template x-for="p in pedidosHistorialFiltrados" :key="p.id_pdomicilio">
                        <div class="rep-card rounded-2xl border overflow-hidden opacity-70">
                            <div class="h-1 status-bar-3"></div>
                            <div class="p-3 flex items-center gap-3">
                                <span class="text-xl font-black shrink-0" style="color:#22c55e;" x-text="'#'+p.id_venta"></span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold rep-title text-sm truncate" x-text="p.cliente||'Cliente'"></p>
                                    <p class="text-xs rep-sub truncate" x-text="(p.calle||'')+(p.colonia?' · '+p.colonia:'')"></p>
                                    <p x-show="p.repartidor_nombre" class="text-[10px] rep-sub italic" x-text="'por ' + p.repartidor_nombre"></p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-black text-sm" style="color:#22c55e;" x-text="'$'+Number(p.total).toFixed(2)"></p>
                                    <p class="text-[10px] rep-sub" x-text="formatHora(p.fecha_hora)"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>

</div>

<script>
function repAdmin() {
    return {
        pedidos:            @json($pedidos),
        repartidores:       @json($repartidores),
        statsRepartidores:  @json($statsRepartidores ?? []),
        selections: {},
        cargando: false,
        nuevos: 0,
        _ids: new Set(),
        historialAbierto: false,
        statsAbiertas: false,

        // filtros
        busqueda: '',
        filtroStatus: null,   // null | 0 | 1 | 2 | 3
        filtroRepartidor: '', // '' | 'sin' | id_emp

        get sinAsignar()      { return this.pedidos.filter(p => p.status_reparto == 0).length; },
        get tomados()         { return this.pedidos.filter(p => p.status_reparto == 1).length; },
        get enCamino()        { return this.pedidos.filter(p => p.status_reparto == 2).length; },
        get entregados()      { return this.pedidos.filter(p => p.status_reparto == 3).length; },

        aplicaFiltro(p) {
            if (this.filtroStatus !== null && p.status_reparto != this.filtroStatus) return false;
            if (this.filtroRepartidor === 'sin' && p.id_repartidor) return false;
            if (this.filtroRepartidor && this.filtroRepartidor !== 'sin' && p.id_repartidor != this.filtroRepartidor) return false;
            if (this.busqueda) {
                const q = this.busqueda.toLowerCase();
                const hay = [String(p.id_venta||''), p.cliente||'', p.telefono||'', p.colonia||'', p.calle||'']
                    .some(s => s.toLowerCase().includes(q));
                if (!hay) return false;
            }
            return true;
        },

        get pedidosFiltrados() {
            return this.pedidos.filter(p => p.status_reparto < 3 && this.aplicaFiltro(p));
        },
        get pedidosHistorialFiltrados() {
            return this.pedidos.filter(p => p.status_reparto == 3 && this.aplicaFiltro(p));
        },

        init() {
            this._ids = new Set(this.pedidos.map(p => p.id_pdomicilio));
            setInterval(() => this.refrescar(), 10000);
            setInterval(() => { /* trigger reactivity for tiempos */ this.pedidos = [...this.pedidos]; }, 60000);
        },

        async refrescar() {
            this.cargando = true;
            try {
                const r = await fetch('/repartidor/estado');
                const data = await r.json();
                const prevIds = this._ids;
                let countNuevos = 0;
                const actualizados = data.pedidos.map(p => {
                    const esNuevo = !prevIds.has(p.id_pdomicilio);
                    if (esNuevo) countNuevos++;
                    return { ...p, _nuevo: esNuevo };
                });
                this.pedidos = actualizados;
                this._ids = new Set(actualizados.map(p => p.id_pdomicilio));
                this.repartidores = data.repartidores;
                this.statsRepartidores = data.statsRepartidores || [];
                if (countNuevos > 0) {
                    this.nuevos += countNuevos;
                    setTimeout(() => { this.nuevos = Math.max(0, this.nuevos - countNuevos); }, 6000);
                }
            } catch(e) {}
            this.cargando = false;
        },

        async post(url, body) {
            const r = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(body),
            });
            return r.json();
        },

        async asignar(p) {
            const repId = this.selections[p.id_pdomicilio];
            if (!repId) return;
            try {
                const d = await this.post('/repartidor/asignar', { id_pdomicilio: p.id_pdomicilio, id_repartidor: repId });
                if (d.success) { delete this.selections[p.id_pdomicilio]; await this.refrescar(); }
                else alert(d.error || 'Error al asignar');
            } catch(e) { alert('Error de conexión'); }
        },
        async salir(p) {
            try {
                const d = await this.post('/repartidor/salir', { id_pdomicilio: p.id_pdomicilio });
                if (d.success) await this.refrescar();
                else alert(d.error || 'Error');
            } catch(e) { alert('Error de conexión'); }
        },
        async reasignar(p) {
            const repId = this.selections[p.id_pdomicilio];
            if (!repId) return;
            try {
                const d = await this.post('/repartidor/reasignar', { id_pdomicilio: p.id_pdomicilio, id_repartidor: repId });
                if (d.success) { delete this.selections[p.id_pdomicilio]; await this.refrescar(); }
                else alert(d.error || 'Error al reasignar');
            } catch(e) { alert('Error de conexión'); }
        },
        async entregar(p) {
            try {
                const d = await this.post('/repartidor/entregar', { id_pdomicilio: p.id_pdomicilio });
                if (d.success) await this.refrescar();
                else alert(d.error || 'Error');
            } catch(e) { alert('Error de conexión'); }
        },

        formatHora(dt) {
            if (!dt) return '';
            return new Date(dt.replace(' ', 'T')).toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
        },

        tiempoTranscurrido(p) {
            if (!p.fecha_hora) return '';
            const start = new Date(p.fecha_hora.replace(' ', 'T'));
            const min = Math.floor((Date.now() - start.getTime()) / 60000);
            if (min < 1) return 'recién';
            if (min < 60) return `hace ${min} min`;
            const h = Math.floor(min/60), m = min % 60;
            return `hace ${h}h${m ? ' '+m+'m' : ''}`;
        },
        tiempoClass(p) {
            if (!p.fecha_hora) return '';
            const min = Math.floor((Date.now() - new Date(p.fecha_hora.replace(' ', 'T')).getTime()) / 60000);
            if (min >= 45) return 'time-urgent';
            if (min >= 25) return 'time-warn';
            return 'rep-sub';
        },

        mapsUrl(p) {
            const partes = [p.calle, p.manzana ? 'Mza '+p.manzana : '', p.lote ? 'Lt '+p.lote : '', p.colonia].filter(Boolean);
            return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(partes.join(', '));
        },
    };
}
</script>
@endsection
