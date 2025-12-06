@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- TÍTULO --}}
    <h1 class="text-3xl font-bold mb-6 flex items-center gap-3">
        <i data-lucide="file-plus" class="w-7 h-7 text-emerald-400"></i>
        Nuevo Test Automático para: {{ $simulacion->titulo }}
    </h1>

    {{-- FORM --}}
    <form action="{{ route('admin.simulaciones.tests.store', $simulacion->id) }}"
          method="POST"
          class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl space-y-6">
        @csrf

        @include('admin.tests.partials._form')

        <div class="flex justify-between items-center pt-4 border-t border-white/10">

            {{-- BOTÓN VOLVER --}}
            <a href="{{ route('admin.simulaciones.edit', $simulacion->id) }}"
               class="px-5 py-2 rounded-lg bg-gray-600/30 hover:bg-gray-600/50 text-white transition flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                Cancelar
            </a>

            {{-- GUARDAR --}}
            <button class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white shadow flex items-center gap-2">
                <i data-lucide="save" class="w-5 h-5"></i>
                Guardar Test
            </button>

        </div>

    </form>

</div>

@endsection
