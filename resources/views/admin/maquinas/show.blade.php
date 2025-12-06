@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 flex items-center gap-3">
        <i data-lucide="cpu" class="w-8 h-8 text-emerald-400"></i>
        Máquina: {{ $maquina->codigo }}
    </h1>

    <div class="bg-white/5 border border-white/10 rounded-xl p-6 space-y-8">

        {{-- INFO PRINCIPAL --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="p-4 bg-black/20 rounded-lg border border-white/10">
                <h3 class="text-sm text-white/60">Simulación</h3>
                <p class="font-semibold">{{ $maquina->simulacion->titulo }}</p>
            </div>

            <div class="p-4 bg-black/20 rounded-lg border border-white/10">
                <h3 class="text-sm text-white/60">Usuario</h3>
                <p class="font-semibold">{{ $maquina->user->name }}</p>
            </div>

            <div class="p-4 bg-black/20 rounded-lg border border-white/10">
                <h3 class="text-sm text-white/60">Estado</h3>
                <p class="font-semibold capitalize">{{ $maquina->estado }}</p>
            </div>

            <div class="p-4 bg-black/20 rounded-lg border border-white/10">
                <h3 class="text-sm text-white/60">Puerto Acceso</h3>
                <p class="font-mono text-emerald-400">{{ $maquina->puerto }}</p>
            </div>

            <div class="p-4 bg-black/20 rounded-lg border border-white/10">
                <h3 class="text-sm text-white/60">Container</h3>
                <p class="font-mono">{{ $maquina->nombre_container ?? 'N/A' }}</p>
            </div>

            <div class="p-4 bg-black/20 rounded-lg border border-white/10">
                <h3 class="text-sm text-white/60">URL acceso</h3>
                <p class="font-mono text-cyan-400">{{ $maquina->url_acceso ?? 'N/A' }}</p>
            </div>

        </div>

        {{-- LOGS --}}
        <hr class="border-white/20">

        <h2 class="text-xl font-bold mb-4">Últimos Logs</h2>

        @forelse($maquina->logs as $log)
            <div class="p-3 bg-black/30 border border-white/10 rounded mb-2">
                <p class="font-mono text-xs text-emerald-400">
                    [{{ $log->metodo }}] {{ $log->endpoint }}
                </p>
                <p class="text-white/60 text-xs">Status: {{ $log->status_code }}</p>
            </div>
        @empty
            <p class="text-white/60">Sin logs recientes.</p>
        @endforelse

    </div>

</div>

@endsection
