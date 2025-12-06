@extends('layouts.user')

@section('content')

<div class="max-w-5xl mx-auto py-10">

    <h1 class="text-3xl font-bold text-white mb-6 flex items-center gap-2">
        <i data-lucide="server" class="w-8 h-8 text-emerald-400"></i>
        Historial de Máquinas
    </h1>

    @if($maquinas->isEmpty())
        <div class="bg-white/5 border border-white/10 p-6 rounded-xl text-center text-white/60">
            No tienes máquinas creadas todavía.
        </div>
    @else

    <div class="space-y-4">
        @foreach($maquinas as $m)
        <a href="{{ route('maquinas.show', $m->id) }}"
           class="block bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/10 transition">

            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl text-white font-semibold">
                        {{ $m->simulacion->titulo }}
                    </h3>

                    <p class="text-white/60 text-sm">
                        Puerto: <span class="text-emerald-400">{{ $m->puerto }}</span>
                        • Estado: <span class="text-emerald-400">{{ ucfirst($m->estado) }}</span>
                    </p>

                    <p class="text-white/40 text-sm mt-1">
                        Iniciada: {{ $m->fecha_inicio ?? '—' }}
                    </p>
                </div>

                <i data-lucide="chevron-right" class="w-6 h-6 text-white/50"></i>
            </div>
        </a>
        @endforeach
    </div>

    @endif

</div>

@endsection
