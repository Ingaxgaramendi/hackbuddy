@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold mb-6 flex items-center gap-3">
        <i data-lucide="file-edit" class="w-7 h-7 text-amber-400"></i>
        Editar Test Automático
    </h1>

    <form method="POST"
          action="{{ route('admin.simulaciones.tests.update', [$test->simulacion_id, $test->id]) }}"
          class="bg-white/5 border border-white/10 rounded-xl p-6 space-y-6">
        @csrf
        @method('PUT')

        @include('admin.tests.partials._form')

        <div class="flex justify-between">

            <a href="{{ route('admin.simulaciones.edit', $test->simulacion_id) }}"
               class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white">
                Cancelar
            </a>

            <button class="px-5 py-2 bg-emerald-600 rounded-lg text-white hover:bg-emerald-700">
                Guardar Cambios
            </button>

        </div>
    </form>

    {{-- MODAL ELIMINAR --}}
    @include('admin.tests.partials._delete-modal')

</div>

@endsection
