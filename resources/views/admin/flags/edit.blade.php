@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- TÍTULO --}}
    <div class="flex items-center gap-3 mb-8">
        <i data-lucide="pencil" class="w-7 h-7 text-amber-400"></i>
        <h1 class="text-3xl font-bold">Editar Flag</h1>
    </div>

    {{-- FORMULARIO --}}
    <form method="POST"
          action="{{ route('admin.simulaciones.flags.update', [$simulacion->id, $flag->id]) }}"
          class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-xl">

        @csrf
        @method('PUT')

        {{-- FORM PARTIAL --}}
        <div class="space-y-6">
            @include('admin.flags.partials.form')
        </div>

        {{-- BOTONES --}}
        <div class="mt-8 flex justify-end gap-3">

            <a href="{{ route('admin.simulaciones.edit', $simulacion->id) }}"
               class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white transition">
                Cancelar
            </a>

            <button class="px-5 py-2 bg-amber-600 hover:bg-amber-700 rounded-lg text-white shadow transition">
                Actualizar Flag
            </button>

        </div>

    </form>

</div>

@endsection
