@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- TÍTULO --}}
    <div class="flex items-center gap-3 mb-8">
        <i data-lucide="flag" class="w-7 h-7 text-emerald-400"></i>
        <h1 class="text-3xl font-bold">Añadir Flag a: {{ $simulacion->titulo }}</h1>
    </div>

    {{-- FORM --}}
    <form method="POST"
          action="{{ route('admin.simulaciones.flags.store', $simulacion->id) }}"
          class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl space-y-6">

        @csrf

        {{-- CAMPOS --}}
        @include('admin.flags.partials.form')

        {{-- BOTONES --}}
        <div class="mt-8 flex justify-end gap-3">

            {{-- CANCELAR --}}
            <a href="{{ route('admin.simulaciones.edit', $simulacion->id) }}"
               class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white transition">
                Cancelar
            </a>

            {{-- GUARDAR --}}
            <button class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white shadow transition">
                Guardar Flag
            </button>

        </div>

    </form>

</div>

@endsection
