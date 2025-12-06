@extends('layouts.user')

@section('content')

<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-3xl font-bold text-white mb-6">Vista previa del Test IA</h1>

    @foreach($preguntas as $index => $p)
        <div class="bg-white/5 border border-white/10 rounded-xl p-6 mb-5">
            <h2 class="text-xl text-white font-semibold">
                {{ $index + 1 }}. {{ $p['pregunta'] ?? 'Pregunta sin texto' }}
            </h2>

            @if(isset($p['opciones']) && is_array($p['opciones']))
                <ul class="mt-3 text-white/80 space-y-1">
                    <li><strong>A)</strong> {{ $p['opciones'][0] ?? '' }}</li>
                    <li><strong>B)</strong> {{ $p['opciones'][1] ?? '' }}</li>
                    <li><strong>C)</strong> {{ $p['opciones'][2] ?? '' }}</li>
                    <li><strong>D)</strong> {{ $p['opciones'][3] ?? '' }}</li>
                </ul>
            @endif

            <p class="mt-3 text-emerald-300">
                <strong>Respuesta correcta:</strong> {{ $p['respuesta_correcta'] ?? '?' }}
            </p>

            @if(isset($p['explicacion']))
                <p class="mt-2 text-white/70 text-sm">
                    <strong>Explicación:</strong> {{ $p['explicacion'] }}
                </p>
            @endif
        </div>
    @endforeach
</div>

@endsection
