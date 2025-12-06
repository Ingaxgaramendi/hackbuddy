@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- TÍTULO + BOTONES --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
            <i data-lucide="terminal" class="w-8 h-8 text-emerald-400"></i>
            {{ $simulacion->titulo }}
        </h1>

        <div class="flex gap-3">
            <a href="{{ route('admin.simulaciones.edit', $simulacion->id) }}"
               class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition flex items-center gap-2">
                <i data-lucide="pencil" class="w-5 h-5"></i> Editar
            </a>

            <form method="POST" action="{{ route('admin.simulaciones.destroy', $simulacion->id) }}"
                  onsubmit="return confirm('¿Seguro que deseas eliminar esta simulación?')">
                @csrf
                @method('DELETE')

                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2">
                    <i data-lucide="trash" class="w-5 h-5"></i> Eliminar
                </button>
            </form>
        </div>
    </div>

    {{-- CONTENEDOR --}}
    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-xl shadow-xl space-y-10">

        {{-- IMAGEN --}}
        @if ($simulacion->imagen)
            <div class="flex justify-center">
                <img src="{{ asset('storage/'.$simulacion->imagen) }}"
                     class="w-full max-w-xl rounded-xl shadow-md border border-white/10 object-cover">
            </div>
        @endif


        {{-- METADATA --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <span class="text-white/60 text-sm">Tipo</span>
                <p class="text-lg font-semibold capitalize">{{ $simulacion->tipo }}</p>
            </div>

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <span class="text-white/60 text-sm">Categoría</span>
                <p class="text-lg font-semibold">{{ $simulacion->categoria ?? 'Sin categoría' }}</p>
            </div>

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <span class="text-white/60 text-sm">Nivel</span>
                <p class="text-lg font-semibold capitalize">{{ $simulacion->nivel }}</p>
            </div>

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <span class="text-white/60 text-sm">Puntaje Máximo</span>
                <p class="text-lg font-semibold">{{ $simulacion->puntaje_maximo }}</p>
            </div>

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <span class="text-white/60 text-sm">¿Usa VM?</span>
                <p class="text-lg font-semibold">
                    {{ $simulacion->usa_vm ? 'Sí' : 'No' }}
                </p>
            </div>

            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <span class="text-white/60 text-sm">Docker Image</span>
                <p class="text-sm break-all text-emerald-400 font-mono">
                    {{ $simulacion->docker_image ?? 'Sin configurar' }}
                </p>
            </div>

        </div>


        {{-- DESCRIPCIÓN --}}
        <div>
            <h2 class="text-xl font-semibold mb-2">Descripción</h2>
            <p class="text-white/80 leading-relaxed">
                {{ $simulacion->descripcion ?? 'Sin descripción disponible.' }}
            </p>
        </div>

        {{-- CONTENIDO TEÓRICO --}}
        <div>
            <h2 class="text-xl font-semibold mb-2">Contenido Teórico</h2>
            <div class="prose prose-invert max-w-none text-white/80">
                {!! nl2br(e($simulacion->contenido_teorico)) !!}
            </div>
        </div>

        {{-- RELACIONES: FLAGS y TESTS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- FLAGS --}}
            <div class="bg-white/5 p-5 rounded-xl border border-white/10">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i data-lucide="flag" class="w-5 h-5 text-emerald-400"></i>
                    Flags Asociadas ({{ $simulacion->flags->count() }})
                </h3>

                @forelse($simulacion->flags as $flag)
                    <div class="p-3 bg-black/20 rounded-lg mb-2 border border-white/5">
                        <p class="font-semibold">{{ $flag->titulo }}</p>
                        <p class="text-sm text-white/60">Puntos: {{ $flag->puntos }}</p>
                    </div>
                @empty
                    <p class="text-white/60">No hay flags registradas.</p>
                @endforelse
            </div>

            {{-- TESTS AUTOMÁTICOS --}}
            <div class="bg-white/5 p-5 rounded-xl border border-white/10">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i data-lucide="file-check" class="w-5 h-5 text-emerald-400"></i>
                    Tests Automáticos ({{ $simulacion->tests->count() }})
                </h3>

                @forelse($simulacion->tests as $test)
                    <div class="p-3 bg-black/20 rounded-lg mb-2 border border-white/5">
                        <p class="font-semibold">{{ $test->nombre }}</p>
                        <p class="text-sm text-white/60">{{ $test->tipo_test }}</p>
                    </div>
                @empty
                    <p class="text-white/60">No hay tests automáticos.</p>
                @endforelse
            </div>

        </div>

    </div>

</div>

@endsection
