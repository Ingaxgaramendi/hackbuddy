@extends('layouts.admin')

@section('content')

<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
            <i data-lucide="terminal" class="w-8 h-8 text-emerald-400"></i>
            Simulaciones
        </h1>

        <a href="{{ route('admin.simulaciones.create') }}"
            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-xl text-white shadow-lg flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Nueva Simulación
        </a>
    </div>

    {{-- GRID DE TARJETAS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($simulaciones as $sim)
            @include('admin.simulaciones.partials.admin-sim-card', ['sim' => $sim])
        @endforeach

    </div>

    {{-- PAGINACIÓN --}}
    <div class="mt-8">
        {{ $simulaciones->links() }}
    </div>

</div>

@endsection
