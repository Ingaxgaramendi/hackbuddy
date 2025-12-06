@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Nueva Simulación</h1>

    <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-xl p-6">

        <form action="{{ route('admin.simulaciones.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.simulaciones.partials._form')

            <button class="mt-6 w-full py-3 bg-emerald-600 hover:bg-emerald-700 rounded-xl text-white font-bold">
                Crear Simulación
            </button>
        </form>

    </div>

</div>

@endsection
