@extends('layouts.admin')

@section('content')

<div class="p-6">

    {{-- TÍTULO --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
            <i data-lucide="file-check" class="w-8 h-8 text-emerald-400"></i>
            Tests Automáticos
        </h1>
    </div>
{{-- FILTROS --}}
<form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

    {{-- BUSCAR --}}
    <div class="flex flex-col">
        <label class="text-white/70 text-sm mb-1">Buscar</label>
        <input type="text" name="q"
               value="{{ request('q') }}"
               placeholder="Nombre del test..."
               class="h-11 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 text-white focus:ring-emerald-400/40 focus:border-emerald-400/40">
    </div>

    {{-- SIMULACIÓN --}}
    <div class="flex flex-col">
        <label class="text-white/70 text-sm mb-1">Simulación</label>
        <select name="simulacion_id"
                class="h-11 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 text-white focus:ring-emerald-400/40 focus:border-emerald-400/40">
            <option value="" class="bg-[#1a1a1a] text-white">Todas</option>
            @foreach($simulaciones as $sim)
                <option value="{{ $sim->id }}" class="bg-[#1a1a1a] text-white"
                    @selected(request('simulacion_id') == $sim->id)>
                    {{ $sim->titulo }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- TIPO --}}
    <div class="flex flex-col">
        <label class="text-white/70 text-sm mb-1">Tipo</label>
        <select name="tipo_test"
                class="h-11 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 text-white focus:ring-emerald-400/40 focus:border-emerald-400/40">
            <option value="" class="bg-[#1a1a1a] text-white">Todos</option>

            <option value="http" class="bg-[#1a1a1a] text-white"
                @selected(request('tipo_test')==='http')>HTTP Request</option>

            <option value="port_scan" class="bg-[#1a1a1a] text-white"
                @selected(request('tipo_test')==='port_scan')>Port Scan</option>

            <option value="flag" class="bg-[#1a1a1a] text-white"
                @selected(request('tipo_test')==='flag')>Flag Check</option>

            <option value="file" class="bg-[#1a1a1a] text-white"
                @selected(request('tipo_test')==='file')>File Exists</option>
        </select>
    </div>

    {{-- BOTÓN FILTRAR --}}
    <div class="flex items-end">
        <button class="w-full h-11 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white font-semibold">
            Filtrar
        </button>
    </div>

</form>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 backdrop-blur-xl shadow">

        @if ($tests->count() === 0)
            <p class="text-white/70 text-center py-6">
                Aún no existen tests registrados.
            </p>
        @else

        <table class="w-full text-white/80">
            <thead class="text-white border-b border-white/10">
                <tr>
                    <th class="py-3 text-left">Nombre</th>
                    <th class="py-3 text-left">Simulación</th>
                    <th class="py-3 text-left">Tipo</th>
                    <th class="py-3 text-left">Puntos</th>
                    <th class="py-3 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($tests as $test)
                    <tr class="border-b border-white/5 hover:bg-white/10 transition">

                        <td class="py-3 font-semibold">
                            {{ $test->nombre }}
                        </td>

                        <td class="py-3">
                            <span class="text-emerald-400">
                                {{ $test->simulacion->titulo }}
                            </span>
                        </td>

                        <td class="py-3 capitalize">
                            {{ $test->tipo_test }}
                        </td>

                        <td class="py-3">
                            {{ $test->puntos }}
                        </td>

                        <td class="py-3 text-right">

                            {{-- VER SIMULACION --}}
                            <a href="{{ route('admin.simulaciones.edit', $test->simulacion->id) }}"
                               class="text-cyan-400 hover:underline mr-3">
                                Ver Simulación
                            </a>

                            {{-- ELIMINAR --}}
                            <form action="{{ route('admin.tests.destroy', $test->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('¿Eliminar este test?')">

                                @csrf
                                @method('DELETE')

                                <button class="text-red-400 hover:underline">
                                    Eliminar
                                </button>

                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="mt-6">
            {{ $tests->links() }}
        </div>

        @endif

    </div>

</div>

@endsection
