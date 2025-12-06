@extends('layouts.user')

@section('content')

<div class="max-w-3xl mx-auto py-12 space-y-10" x-data="testIA({{ count($preguntas) }})">

    {{-- TÍTULO --}}
    <div class="text-center">
        <h1 class="text-4xl font-bold text-white">Test IA</h1>
        <p class="text-white/60">Selecciona la respuesta correcta en cada pregunta para completar el desafío ⚡</p>
    </div>

    {{-- BARRA DE PROGRESO --}}
    <div class="w-full bg-white/10 rounded-full h-4 overflow-hidden shadow-lg">
        <div class="h-full bg-emerald-500 transition-all duration-500"
             :style="`width: ${(preguntaActual / total) * 100}%`"></div>
    </div>

    {{-- CONTADOR --}}
    <p class="text-center text-white/70 text-lg">
        Pregunta <span class="text-emerald-400 font-bold" x-text="preguntaActual"></span>
        de {{ count($preguntas) }}
    </p>

    {{-- FORMULARIO --}}
    <form action="{{ route('tests.ia.resolver') }}" method="POST" class="space-y-10">
        @csrf

        @foreach($preguntas as $i => $p)

            <div x-show="preguntaActual === {{ $i+1 }}"
                 x-transition.opacity.duration.400ms
                 class="bg-gradient-to-b from-[#171b21] to-[#111418]
                        border border-white/10 rounded-2xl p-8 shadow-xl">

                {{-- PREGUNTA --}}
                <h2 class="text-2xl font-semibold text-white mb-6">
                    {{ $i + 1 }}. {{ $p['pregunta'] }}
                </h2>

                {{-- OPCIONES --}}
                <div class="space-y-3">
                    @foreach($p['opciones'] as $k => $opcion)

                        <label class="flex items-center gap-3 p-4 rounded-xl
                                       bg-white/5 border border-white/10
                                       hover:bg-white/10 transition cursor-pointer
                                       text-white group">

                            <input type="radio"
                                   name="respuesta[{{ $i }}]"
                                   value="{{ $k }}"
                                   class="accent-emerald-500 w-5 h-5"
                                   @change="marcarRespuesta()">

                            <span class="text-lg">{{ chr(65 + $k) }}) {{ $opcion }}</span>

                        </label>
                    @endforeach
                </div>

                {{-- CORRECTA --}}
                <input type="hidden" name="correcta[{{ $i }}]" value="{{ $p['correcta'] }}">

            </div>

        @endforeach

        {{-- BOTÓN SIGUIENTE / FINALIZAR --}}
        <div class="text-center">
            <button type="button"
                    x-show="preguntaActual < total"
                    @click="siguiente()"
                    class="px-8 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600
                           text-white font-semibold shadow-lg transition
                           hover:shadow-emerald-600/30">
                Siguiente →
            </button>

            <button type="submit"
                    x-show="preguntaActual === total"
                    class="px-8 py-3 rounded-xl bg-purple-600 hover:bg-purple-700
                           text-white font-semibold shadow-lg transition
                           hover:shadow-purple-500/30">
                Finalizar Test 🚀
            </button>
        </div>

    </form>
</div>

{{-- SCRIPT INTERACTIVO --}}
<script>
    function testIA(totalPreguntas) {
        return {
            total: totalPreguntas,
            preguntaActual: 1,

            siguiente() {
                if (this.preguntaActual < this.total) {
                    this.preguntaActual++;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            marcarRespuesta() {
                // Animación pequeña al marcar
                const audio = new Audio("https://assets.mixkit.co/active_storage/sfx/2577/2577-preview.mp3");
                audio.volume = 0.2;
                audio.play();
            }
        }
    }
</script>

@endsection
