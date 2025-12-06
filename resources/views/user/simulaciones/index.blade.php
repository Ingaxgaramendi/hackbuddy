@extends('layouts.user')

@section('content')
<div class="flex flex-col h-full">

    {{-- HEADER GLASS --}}
    <div class="sticky top-0 z-30 h-[90px] backdrop-blur-xl bg-[rgba(20,20,20,0.6)]
                border-b border-white/10 shadow-lg">
        <div class="h-full px-8 flex items-center justify-between">

            <h1 class="text-white text-2xl tracking-tight">
                Simulaciones de Ciberataques
            </h1>

            <div class="flex items-center gap-4">

                {{-- SEARCH --}}
                <div class="relative">
                    <i data-lucide="search"
                       class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/40"></i>

                    <input
                        type="text"
                        placeholder="Buscar simulaciones..."
                        class="pl-10 w-80 bg-white/5 border-white/10 text-white
                                placeholder:text-white/40 rounded-lg
                                focus:border-cyan-400/50 focus:ring-2 focus:ring-cyan-400/20
                                transition-all"
                    >
                </div>

                {{-- SETTINGS --}}
                <button class="w-10 h-10 rounded-full bg-white/5 border border-white/10
                               flex items-center justify-center hover:bg-white/10 hover:border-white/20">
                    <i data-lucide="settings" class="w-5 h-5 text-white/70"></i>
                </button>

                {{-- NOTIFS --}}
                <button class="relative w-10 h-10 rounded-full bg-white/5 border border-white/10
                                flex items-center justify-center hover:bg-white/10 hover:border-white/20">
                    <i data-lucide="bell" class="w-5 h-5 text-white/70"></i>

                    <span class="absolute -top-1 -right-1 w-5 h-5 text-[10px]
                                 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full
                                 flex items-center justify-center text-white">
                        3
                    </span>
                </button>

            </div>
        </div>
    </div>

    {{-- CONTENIDO --}}
    <div class="flex-1 overflow-y-auto px-8 py-8 bg-[#0F0F0F]">

        {{-- GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- LOOP REAL DE LARAVEL --}}
            @foreach ($simulaciones as $simulacion)
                @include('user.simulaciones.partials.simulacion-card', ['simulacion' => $simulacion])
            @endforeach

        </div>

        {{-- EMPTY STATE --}}
        @if($simulaciones->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center mb-4">
                    <i data-lucide="search" class="w-10 h-10 text-white/30"></i>
                </div>

                <h3 class="text-white text-xl mb-2">No se encontraron simulaciones</h3>
                <p class="text-white/50 text-sm">Intenta con otro término de búsqueda</p>
            </div>
        @endif

    </div>

</div>
@endsection
