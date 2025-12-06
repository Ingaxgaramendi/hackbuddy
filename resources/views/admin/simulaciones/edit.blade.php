@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
            <i data-lucide="terminal" class="w-8 h-8 text-emerald-400"></i>
            Editar Simulación
        </h1>

        <a href="{{ route('admin.simulaciones.index') }}"
           class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-white">
            Volver
        </a>
    </div>

    {{-- FORMULARIO --}}
    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-xl shadow-xl space-y-10">

        <form action="{{ route('admin.simulaciones.update', $simulacion->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf
            @method('PUT')

            @include('admin.simulaciones.partials._form')

            <div class="text-right">
                <button class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow">
                    Guardar Cambios
                </button>
            </div>
        </form>

        {{-- SEPARADOR --}}
        <hr class="border-white/10 my-10">

{{-- TESTS AUTOMÁTICOS --}}
<div class="bg-white/5 rounded-xl border border-white/10 p-6 mb-10">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold flex items-center gap-2">
            <i data-lucide="file-badge" class="w-5 h-5 text-emerald-400"></i>
            Tests Automáticos
        </h2>

        <a href="{{ route('admin.simulaciones.tests.create', $simulacion->id) }}"
           class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 rounded-lg text-white transition">
            + Añadir Test
        </a>
    </div>

    @forelse($simulacion->tests as $test)
        <div class="p-4 mb-3 bg-black/20 rounded-lg border border-white/5">

            <div class="flex justify-between">
                <div>
                    <p class="font-semibold text-white">{{ $test->nombre }}</p>
                    <p class="text-white/60 text-sm">{{ $test->tipo_test }}</p>

                    <p class="text-emerald-400 text-sm font-mono mt-1">
                        Puntos: {{ $test->puntos }}
                    </p>
                </div>

<div class="flex items-center gap-4 min-w-[140px] justify-end">

    {{-- Editar --}}
    <a href="{{ route('admin.simulaciones.tests.edit', [$simulacion->id, $test->id]) }}"
       class="text-cyan-400 hover:underline text-sm">
        Editar
    </a>

    {{-- Eliminar --}}
    <form action="{{ route('admin.tests.destroy', $test->id) }}"
          method="POST"
          onsubmit="return confirm('¿Seguro que deseas eliminar este test?')">
        @csrf
        @method('DELETE')

        <button class="text-red-400 hover:underline text-sm">
            Eliminar
        </button>
    </form>

</div>

            </div>

        </div>
    @empty
        <p class="text-white/60">No hay tests automáticos registrados.</p>
    @endforelse

</div>
{{-- FLAGS --}}
<div class="bg-white/5 rounded-xl border border-white/10 p-6 mb-10">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold flex items-center gap-2">
            <i data-lucide="flag" class="w-5 h-5 text-emerald-400"></i>
            Flags de la Simulación
        </h2>

        <a href="{{ route('admin.simulaciones.flags.create', $simulacion->id) }}"
           class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white transition">
            + Añadir Flag
        </a>
    </div>

    @forelse($simulacion->flags as $flag)
        <div class="p-4 mb-3 bg-black/20 rounded-lg border border-white/5">

            <div class="flex justify-between">
                <div>
                    <p class="font-semibold text-white">{{ $flag->titulo }}</p>
                    <p class="text-white/60 text-sm">{{ $flag->descripcion }}</p>
                    <p class="text-emerald-400 text-sm font-mono mt-1">
                        Puntos: {{ $flag->puntos }}
                    </p>
                </div>

                <div class="flex items-center gap-4 min-w-[140px] justify-end">


                    {{-- Editar --}}
                    <a href="{{ route('admin.simulaciones.flags.edit', [$simulacion->id, $flag->id]) }}"
                       class="text-cyan-400 hover:underline text-sm">
                        Editar
                    </a>

                    {{-- Eliminar --}}
                    <button onclick="openFlagDeleteModal({{ $flag->id }})"
                            class="text-red-400 hover:underline text-sm">
                        Eliminar
                    </button>

                </div>
            </div>

        </div>
    @empty
        <p class="text-white/60">No hay flags registradas.</p>
    @endforelse

</div>


    </div>

</div>

{{-- MODAL DE ELIMINACIÓN --}}
@include('admin.flags._delete-modal')

<script>
function openDeleteModal(flagId) {
    const form = document.getElementById('deleteFlagForm');
    form.action = `/admin/flags/${flagId}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

@endsection
