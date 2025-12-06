@extends('layouts.admin')

@section('content')

<div class="px-8 py-6">

    {{-- TÍTULO --}}
    <h1 class="text-3xl font-bold text-white mb-6">
        Panel de Administración
    </h1>

    {{-- TOP STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        {{-- Usuarios --}}
        <div class="bg-[#1A1A1A] border border-white/10 p-6 rounded-2xl shadow-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-white/70 text-sm">Usuarios registrados</h2>
                <i data-lucide="users" class="text-cyan-400"></i>
            </div>
            <p class="text-3xl font-bold mt-3">{{ $usuariosCount }}</p>
        </div>

        {{-- Simulaciones --}}
        <div class="bg-[#1A1A1A] border border-white/10 p-6 rounded-2xl shadow-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-white/70 text-sm">Simulaciones creadas</h2>
                <i data-lucide="shield" class="text-emerald-400"></i>
            </div>
            <p class="text-3xl font-bold mt-3">{{ $simulacionesCount }}</p>
        </div>

        {{-- Máquinas activas --}}
        <div class="bg-[#1A1A1A] border border-white/10 p-6 rounded-2xl shadow-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-white/70 text-sm">Máquinas activas</h2>
                <i data-lucide="server" class="text-blue-400"></i>
            </div>
            <p class="text-3xl font-bold mt-3">{{ $maquinasActivas }}</p>
        </div>

        {{-- Tests IA --}}
        <div class="bg-[#1A1A1A] border border-white/10 p-6 rounded-2xl shadow-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-white/70 text-sm">Tests IA generados</h2>
                <i data-lucide="brain" class="text-pink-400"></i>
            </div>
            <p class="text-3xl font-bold mt-3">{{ $testsCount }}</p>
        </div>

    </div>

    {{-- ACTIVIDAD RECIENTE --}}
    <h2 class="text-xl font-semibold text-white mb-4">Actividad reciente</h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Últimos usuarios --}}
        <div class="bg-[#1A1A1A] p-6 border border-white/10 rounded-2xl">
            <h3 class="text-white mb-4 font-semibold">Últimos usuarios</h3>

            <ul class="space-y-3">
                @foreach ($ultimosUsuarios as $u)
                    <li class="flex items-center justify-between text-white/80">
                        <span>{{ $u->name }}</span>
                        <span class="text-white/40 text-sm">{{ $u->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Últimas simulaciones creadas --}}
        <div class="bg-[#1A1A1A] p-6 border border-white/10 rounded-2xl">
            <h3 class="text-white mb-4 font-semibold">Simulaciones recientes</h3>

            <ul class="space-y-3">
                @foreach ($ultimasSimulaciones as $s)
                    <li class="flex items-center justify-between text-white/80">
                        <span>{{ $s->titulo }}</span>
                        <span class="text-white/40 text-sm">{{ $s->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>

    {{-- LOGS --}}
    <div class="mt-10 bg-[#1A1A1A] p-6 border border-white/10 rounded-2xl">
        <h3 class="text-white mb-4 font-semibold flex items-center gap-2">
            <i data-lucide="alert-triangle" class="text-red-400"></i>
            Logs recientes
        </h3>

        @foreach ($logs as $log)
            <div class="flex justify-between py-2 border-b border-white/5">
                <span class="text-white/70">{{ $log->mensaje }}</span>
                <span class="text-white/40 text-sm">{{ $log->created_at->diffForHumans() }}</span>
            </div>
        @endforeach
    </div>

</div>

<script>
    lucide.createIcons();
</script>

@endsection
