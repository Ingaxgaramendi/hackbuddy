@extends('layouts.user')

@section('content')

<div class="max-w-5xl mx-auto py-10 space-y-10">

    {{-- TÍTULO --}}
    <div class="flex items-center gap-3 mb-6">
        <i data-lucide="terminal" class="w-8 h-8 text-emerald-400"></i>
        <h1 class="text-3xl font-bold text-white">
            {{ $simulacion->titulo }}
        </h1>
    </div>

    {{-- IMAGEN --}}
    @if($simulacion->imagen)
    <div class="w-full">
        <img src="{{ asset('storage/'.$simulacion->imagen) }}"
             class="rounded-xl w-full max-h-80 object-cover border border-white/10 shadow-lg">
    </div>
    @endif

    {{-- DESCRIPCIÓN --}}
    <div class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl">
        <h2 class="text-xl font-semibold text-white mb-3 flex items-center gap-2">
            <i data-lucide="info" class="w-5 h-5 text-emerald-400"></i>
            Descripción
        </h2>

        <p class="text-white/70 leading-relaxed">
            {{ $simulacion->descripcion }}
        </p>
    </div>

    {{-- CONTENIDO TEÓRICO (ESTO DEBE MOSTRAR) --}}
    @if($simulacion->contenido_teorico)

@php
    // Separar secciones por "# Titulo"
    $secciones = preg_split('/\#\s*(.+)/', $simulacion->contenido_teorico, -1, PREG_SPLIT_DELIM_CAPTURE);
@endphp

<div class="space-y-6">

@for($i = 1; $i < count($secciones); $i += 2)
    @php
        $titulo = trim($secciones[$i]);
        $contenido = nl2br(e(trim($secciones[$i+1])));
        $iconos = [
            'Objetivo' => 'target',
            'Pasos' => 'list-checks',
            'Pasos Sugeridos' => 'list-checks',
            'Teoría' => 'book-open',
            'Teoría Clave' => 'book-open',
            'Pistas' => 'lightbulb',
        ];
        $icono = $iconos[$titulo] ?? 'file-text';
    @endphp

    <div class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl">
        <h2 class="text-xl font-semibold flex items-center gap-2 text-white mb-3">
            <i data-lucide="{{ $icono }}" class="w-5 h-5 text-emerald-400"></i>
            {{ $titulo }}
        </h2>

        <div class="text-white/80 leading-relaxed">{!! $contenido !!}</div>
    </div>

@endfor

</div>

@endif


    {{-- OBJETIVO --}}
    @if($simulacion->objetivo ?? false)
    <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-6">
        <h2 class="text-xl font-semibold text-emerald-300 mb-3 flex items-center gap-2">
            <i data-lucide="target" class="w-5 h-5"></i>
            Objetivo
        </h2>

        <p class="text-white/80 leading-relaxed">
            {!! nl2br(e($simulacion->objetivo)) !!}
        </p>
    </div>
    @endif

    {{-- PASOS SUGERIDOS --}}
    @if($simulacion->pasos ?? false)
    <div class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl">
        <h2 class="text-xl font-semibold text-white mb-3 flex items-center gap-2">
            <i data-lucide="list-checks" class="w-5 h-5 text-emerald-400"></i>
            Pasos Sugeridos
        </h2>

        <div class="text-white/70 space-y-2">
            {!! nl2br(e($simulacion->pasos)) !!}
        </div>
    </div>
    @endif

    {{-- PISTAS --}}
    @if($simulacion->pistas ?? false)
    <div class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl">
        <h2 class="text-xl font-semibold text-white mb-3 flex items-center gap-2">
            <i data-lucide="lightbulb" class="w-5 h-5 text-amber-400"></i>
            Pistas
        </h2>

        <div class="text-white/70 space-y-2">
            {!! nl2br(e($simulacion->pistas)) !!}
        </div>
    </div>
    @endif

    {{-- BOTÓN INICIAR --}}
<div class="text-center mt-10">
    <button
        onclick="iniciarSimulacion({{ $simulacion->id }})"
        class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl shadow-lg
               hover:from-emerald-600 hover:to-teal-700 transition text-lg font-semibold">
        Iniciar Simulación 🚀
    </button>
</div>


</div>
<script>
function iniciarSimulacion(id) {

    // Mostrar loading bonito
    const loader = document.createElement("div");
    loader.innerHTML = `
        <div class="fixed inset-0 bg-black/60 backdrop-blur-md flex items-center justify-center z-50">
            <div class="text-center space-y-4">
                <div class="animate-spin h-12 w-12 border-4 border-emerald-500 border-t-transparent rounded-full mx-auto"></div>
                <p class="text-white text-lg font-semibold">Iniciando máquina virtual... 🔥</p>
            </div>
        </div>`;
    document.body.appendChild(loader);

    fetch("/api/maquinas/crear", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        credentials: "include",
        body: JSON.stringify({
            simulacion_id: id
        })
    })
    .then(res => res.json())
    .then(data => {
        document.body.removeChild(loader);

        if (data.url) {
            window.location.href = data.url; 
        } else {
            alert("❌ Error: " + data.error);
        }
    })
    .catch(err => {
        document.body.removeChild(loader);
        alert("Error inesperado: " + err);
    });
}
</script>

@endsection
