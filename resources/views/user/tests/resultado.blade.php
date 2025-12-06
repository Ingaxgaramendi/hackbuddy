@extends('layouts.user')

@section('content')

<div class="max-w-2xl mx-auto py-16 text-center space-y-8">

    {{-- TÍTULO --}}
    <h1 class="text-5xl font-extrabold text-white tracking-tight">
        Resultado del Test IA
    </h1>

    <p class="text-white/60 text-lg">
        ¡Buen trabajo completando el desafío generado por la IA! ⚡
    </p>

    {{-- CARD PRINCIPAL --}}
    <div class="bg-gradient-to-b from-[#161a1f] to-[#0f1215] border border-white/10
                rounded-2xl p-10 shadow-xl">

        {{-- CÍRCULO DE PUNTAJE --}}
        <div class="flex justify-center mb-6">
            <div class="w-36 h-36 rounded-full border-4 border-emerald-500
                        flex items-center justify-center shadow-lg"
                 style="box-shadow: 0 0 20px rgba(16,185,129,0.6);">
                <span class="text-4xl font-bold text-emerald-400">
                    {{ $puntaje }} / {{ $total }}
                </span>
            </div>
        </div>

        {{-- TEXTO DE EVALUACIÓN --}}
        <p class="text-xl text-white mt-4 font-semibold">
            @if($puntaje == $total)
                ¡Perfecto! 🧠🔥 Eres todo un maestro del hacking.
            @elseif($puntaje >= $total / 2)
                ¡Buen trabajo! Sigue practicando 💪⚡
            @else
                ¡Vamos a mejorar! Cada fallo es aprendizaje 😈📚
            @endif
        </p>
    </div>

    {{-- BOTÓN --}}
    <a href="{{ route('tests.generar') }}"
       class="inline-block mt-4 bg-emerald-500 hover:bg-emerald-600 text-white
              px-8 py-4 rounded-xl font-semibold shadow-lg transition
              hover:shadow-emerald-600/30">
        Generar otro test 🚀
    </a>

</div>

@endsection

