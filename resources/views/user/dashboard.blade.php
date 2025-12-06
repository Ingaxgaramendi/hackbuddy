@extends('layouts.user')

@section('content')

{{-- === BIENVENIDA === --}}
<div class="mb-10">
    <h1 class="text-4xl font-bold mb-2">
        Bienvenido,
        <span class="text-[#00FF7F]">{{ auth()->user()->name }}</span> 👋
    </h1>

    <p class="text-[#E9ECEF]/60 text-lg">
        Tu laboratorio virtual de ciberseguridad
    </p>
</div>


{{-- === BANNER PRINCIPAL === --}}
<div class="relative p-8 rounded-xl
            bg-gradient-to-br from-[#00FF7F]/20 via-[#6A5ACD]/10 to-[#1A1D21]/40
            border border-[#00FF7F]/20 overflow-hidden">

    {{-- efectos de luz --}}
    <div class="absolute top-0 right-0 w-72 h-72
                bg-[#6A5ACD]/10 rounded-full blur-3xl"></div>

    <div class="absolute bottom-0 left-0 w-72 h-72
                bg-[#00FF7F]/10 rounded-full blur-3xl"></div>

    {{-- contenido --}}
    <div class="relative z-20">
        <h2 class="text-3xl md:text-4xl font-semibold mb-4">
            Hola, <span class="text-[#00FF7F]">{{ auth()->user()->name }}</span> 👋
        </h2>

        <p class="text-[#E9ECEF]/80 text-lg mb-6">
            Bienvenido de vuelta a tu laboratorio HackBuddy
        </p>

        {{-- estadísticas rápidas --}}
        <div class="flex flex-wrap gap-4">
            <div class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md rounded-lg">
                <i data-lucide="zap" class="w-5 h-5 text-[#00FF7F]"></i>
                <span class="text-sm">Nivel: Intermedio</span>
            </div>

            <div class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md rounded-lg">
                <i data-lucide="trophy" class="w-5 h-5 text-[#6A5ACD]"></i>
                <span class="text-sm">{{ auth()->user()->puntaje_total ?? 0 }} puntos</span>
            </div>

            <div class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md rounded-lg">
                <i data-lucide="award" class="w-5 h-5 text-amber-500"></i>
                <span class="text-sm">Ranking —</span>
            </div>
        </div>
    </div>
</div>


{{-- === ACCESOS RÁPIDOS === --}}
<div class="mt-14">
    <h2 class="text-2xl font-semibold mb-4">Accesos rápidos</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


        {{-- Simulaciones --}}
        <div onclick="window.location='{{ route('simulaciones.index') }}'"
             class="cursor-pointer p-6 rounded-xl
                    bg-white/5 backdrop-blur-xl border border-white/10
                    hover:border-[#00FF7F]/40 transition group">

            <div class="flex items-start justify-between mb-4">
                <div class="w-14 h-14 rounded-xl
                            bg-gradient-to-br from-[#00FF7F] to-[#00CC66]
                            flex items-center justify-center
                            group-hover:scale-110 transition">
                    <i data-lucide="target" class="w-7 h-7 text-white"></i>
                </div>

                <span class="px-3 py-1 text-xs rounded-full border
                             border-[#00FF7F]/30 text-[#00FF7F]">
                    {{ $totalSimulaciones ?? '—' }} disponibles
                </span>
            </div>

            <h3 class="text-xl mb-2 group-hover:text-[#00FF7F] transition">
                Simulaciones
            </h3>

            <p class="text-[#E9ECEF]/60 text-sm mb-4">
                Practica ataques reales en entornos seguros.
            </p>

            <button class="flex justify-between w-full text-left text-sm px-2 py-2 hover:text-[#00FF7F]">
                Ir a simulaciones <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>



        {{-- Tests IA --}}
        <div onclick="window.location='{{ route('tests.index') }}'"
             class="cursor-pointer p-6 rounded-xl
                    bg-white/5 backdrop-blur-xl border border-white/10
                    hover:border-[#6A5ACD]/40 transition group">

            <div class="flex items-start justify-between mb-4">
                <div class="w-14 h-14 rounded-xl
                            bg-gradient-to-br from-[#6A5ACD] to-[#8A7AED]
                            flex items-center justify-center
                            group-hover:scale-110 transition">
                    <i data-lucide="brain-circuit" class="w-7 h-7 text-white"></i>
                </div>

                <span class="px-3 py-1 text-xs rounded-full border
                        border-[#6A5ACD]/30 text-[#6A5ACD]">
                    Nuevo
                </span>
            </div>

            <h3 class="text-xl mb-2 group-hover:text-[#6A5ACD] transition">
                Tests IA
            </h3>

            <p class="text-[#E9ECEF]/60 text-sm mb-4">
                Evaluaciones automáticas personalizadas.
            </p>

            <button class="flex justify-between w-full text-left text-sm px-2 py-2 hover:text-[#6A5ACD]">
                Ver tests <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>




        {{-- Historial --}}
        <div onclick="window.location='/historial'"
             class="cursor-pointer p-6 rounded-xl
                    bg-white/5 backdrop-blur-xl border border-white/10
                    hover:border-[#00B4D8]/40 transition group">

            <div class="flex items-start justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br
                            from-[#00B4D8] to-[#0094B8]
                            flex items-center justify-center
                            group-hover:scale-110 transition">
                    <i data-lucide="clock" class="w-7 h-7 text-white"></i>
                </div>

                <span class="px-3 py-1 text-xs rounded-full border
                        border-[#00B4D8]/30 text-[#00B4D8]">—</span>
            </div>

            <h3 class="text-xl mb-2 group-hover:text-[#00B4D8] transition">Historial</h3>

            <p class="text-[#E9ECEF]/60 text-sm mb-4">Revisa tus simulaciones anteriores.</p>

            <button class="flex justify-between w-full text-left text-sm px-2 py-2 hover:text-[#00B4D8]">
                Ir al historial <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>



        {{-- Análisis IA --}}
        <div onclick="window.location='/analisis'"
             class="cursor-pointer p-6 rounded-xl
                    bg-white/5 backdrop-blur-xl border border-white/10
                    hover:border-amber-500/40 transition group">

            <div class="flex items-start justify-between mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br
                            from-amber-400 to-orange-500
                            flex items-center justify-center
                            group-hover:scale-110 transition">
                    <i data-lucide="line-chart" class="w-7 h-7 text-white"></i>
                </div>

                <span class="px-3 py-1 text-xs rounded-full border
                              border-amber-500/40 text-amber-500">
                    Actualizado
                </span>
            </div>

            <h3 class="text-xl mb-2 group-hover:text-amber-400 transition">
                Feedback & Stats
            </h3>

            <p class="text-[#E9ECEF]/60 text-sm mb-4">
                Analiza tu rendimiento y recibe feedback inteligente.
            </p>

            <button class="flex justify-between w-full text-left text-sm px-2 py-2 hover:text-amber-400">
                Ver análisis <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>

    </div>
</div>


<script> lucide.createIcons(); </script>

@endsection
