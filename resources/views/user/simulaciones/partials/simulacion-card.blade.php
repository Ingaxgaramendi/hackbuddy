@php
    // Colores del nivel
    $niveles = [
        'basico' => [
            'label' => 'Principiante',
            'color' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30'
        ],
        'intermedio' => [
            'label' => 'Intermedio',
            'color' => 'bg-amber-500/20 text-amber-300 border-amber-500/30'
        ],
        'avanzado' => [
            'label' => 'Avanzado',
            'color' => 'bg-red-500/20 text-red-300 border-red-500/30'
        ]
    ];

    $tipos = [
        'educativa' => 'Simulación Educativa',
        'ofensiva'  => 'Simulación Ofensiva',
        'defensiva' => 'Simulación Defensiva',
    ];
@endphp

<div class="bg-[rgba(25,25,25,0.45)] backdrop-blur-xl
            border border-white/10 rounded-2xl overflow-hidden
            shadow-xl shadow-black/20 hover:shadow-cyan-500/20
            transition-all duration-300">

    {{-- IMAGEN --}}
    <div class="w-full h-40 overflow-hidden relative">

        @if($simulacion->imagen)
            <img src="{{ asset('storage/' . $simulacion->imagen) }}"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-gradient-to-br from-emerald-600 to-teal-700"></div>
        @endif

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-black/30"></div>

        {{-- Badge de Nivel sobre la imagen --}}
        <span class="absolute top-3 right-3 px-3 py-1 text-xs font-medium rounded-lg border
                     {{ $niveles[$simulacion->nivel]['color'] }}">
            {{ $niveles[$simulacion->nivel]['label'] }}
        </span>
    </div>

    {{-- CONTENIDO --}}
    <div class="p-6">

        {{-- TÍTULO --}}
        <h3 class="text-white text-lg font-semibold mb-1 line-clamp-1">
            {{ $simulacion->titulo }}
        </h3>

        {{-- TIPO --}}
        <span class="text-xs text-emerald-400 mb-3 block">
            {{ $tipos[$simulacion->tipo] }}
        </span>

        {{-- DESCRIPCIÓN --}}
        <p class="text-white/50 text-sm mb-4 line-clamp-2">
            {{ $simulacion->descripcion ?: 'Sin descripción disponible.' }}
        </p>

        {{-- FOOTER --}}
        <div class="flex items-center justify-between text-xs text-white/40 mb-4">

            {{-- Categoría --}}
            <div class="flex items-center gap-1">
                <i data-lucide="folder" class="w-3.5 h-3.5"></i>
                <span>{{ $simulacion->categoria ?? 'Sin categoría' }}</span>
            </div>

            {{-- Puntaje máximo --}}
            <div class="flex items-center gap-1">
                <i data-lucide="trophy" class="w-3.5 h-3.5"></i>
                <span>{{ $simulacion->puntaje_maximo }} pts</span>
            </div>

        </div>

        {{-- BOTÓN --}}
        <a href="{{ route('simulaciones.show', $simulacion->slug) }}"
           class="w-full block text-center py-2.5
                  rounded-xl font-medium text-white
                  bg-gradient-to-r from-emerald-500 to-teal-600
                  hover:from-emerald-600 hover:to-teal-700
                  shadow-lg shadow-emerald-500/30
                  transition-all duration-300">
            Iniciar Simulación
        </a>

    </div>
</div>
