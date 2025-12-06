@extends('layouts.admin')

@section('content')

<div class="p-6">

    {{-- TÍTULO --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
            <i data-lucide="cpu" class="w-8 h-8 text-emerald-400"></i>
            Máquinas Activas
        </h1>
    </div>

    {{-- FILTROS --}}
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        {{-- BUSCADOR --}}
        <input type="text" name="search"
               placeholder="Buscar código, container, URL..."
               value="{{ request('search') }}"
               class="bg-[#1a1a1a] border border-white/10 text-white rounded-lg px-3 py-2">

        {{-- FILTRO SIMULACIÓN --}}
        <select name="simulacion_id"
                class="bg-[#1a1a1a] border border-white/10 text-white rounded-lg px-3 py-2">
            <option value="">Simulación...</option>
            @foreach ($simulaciones as $s)
                <option value="{{ $s->id }}" @selected(request('simulacion_id') == $s->id)>
                    {{ $s->titulo }}
                </option>
            @endforeach
        </select>

        {{-- FILTRO USUARIO --}}
        <select name="user_id"
                class="bg-[#1a1a1a] border border-white/10 text-white rounded-lg px-3 py-2">
            <option value="">Usuario...</option>
            @foreach ($usuarios as $u)
                <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>

        {{-- FILTRO ESTADO --}}
        <select name="estado"
                class="bg-[#1a1a1a] border border-white/10 text-white rounded-lg px-3 py-2">
            <option value="">Estado...</option>
            <option value="iniciando" @selected(request('estado')=='iniciando')>Iniciando</option>
            <option value="activa" @selected(request('estado')=='activa')>Activa</option>
            <option value="terminada" @selected(request('estado')=='terminada')>Terminada</option>
            <option value="expirada" @selected(request('estado')=='expirada')>Expirada</option>
        </select>

        {{-- BOTÓN BUSCAR --}}
        <div class="md:col-span-4 flex justify-end">
            <button class="px-4 py-2 bg-emerald-600 rounded-lg hover:bg-emerald-700 text-white">
                Filtrar
            </button>
        </div>

    </form>

    {{-- LISTA DE MÁQUINAS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse ($maquinas as $m)
            <div class="bg-white/5 p-5 rounded-xl border border-white/10 shadow">

                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-white">
                        {{ $m->codigo }}
                    </h3>

                    <span class="text-xs px-2 py-1 rounded bg-emerald-600/30 text-emerald-300">
                        {{ ucfirst($m->estado) }}
                    </span>
                </div>

                <p class="text-white/70 text-sm mb-1">
                    <span class="text-white/40">Simulación:</span>
                    {{ $m->simulacion->titulo }}
                </p>

                <p class="text-white/70 text-sm mb-2">
                    <span class="text-white/40">Usuario:</span>
                    {{ $m->user->name }}
                </p>

                <p class="text-cyan-400 text-sm font-mono break-all">
                    {{ $m->url_acceso ?? 'Sin URL' }}
                </p>

                <div class="mt-4 flex justify-between items-center">
                    <a href="{{ route('admin.maquinas.show', $m->id) }}"
                       class="text-emerald-400 hover:underline text-sm">
                        Ver detalle
                    </a>

                    <form action="{{ route('admin.maquinas.destroy', $m->id) }}"
                          method="POST" onsubmit="return confirm('¿Eliminar máquina?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-400 hover:underline text-sm">
                            Eliminar
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <p class="text-white/60">No hay máquinas registradas.</p>
        @endforelse

    </div>

    <div class="mt-6">
        {{ $maquinas->links() }}
    </div>

</div>

@endsection
