@extends('layouts.admin')

@section('content')

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6 flex items-center gap-3">
        <i data-lucide="list-tree" class="w-8 h-8 text-emerald-400"></i>
        Logs del Sistema
    </h1>

    <div class="bg-white/5 border border-white/10 p-6 rounded-xl">

        {{-- BUSCADOR --}}
        <form method="GET" class="flex gap-4 mb-6">

            <input type="text"
                   name="search"
                   placeholder="Buscar endpoint..."
                   value="{{ request('search') }}"
                   class="bg-black/30 px-3 py-2 rounded border border-white/10 text-white w-1/3">

            <select name="metodo"
                    class="bg-black/30 px-3 py-2 rounded border border-white/10 text-white">
                <option value="">Método</option>
                <option value="GET">GET</option>
                <option value="POST">POST</option>
                <option value="PUT">PUT</option>
            </select>

            <button class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 rounded text-white">
                Filtrar
            </button>
        </form>

        {{-- TABLA --}}
        <table class="w-full text-white/80">
            <thead class="border-b border-white/10">
                <tr>
                    <th class="py-2 text-left">Máquina</th>
                    <th class="text-left">Método</th>
                    <th class="text-left">Endpoint</th>
                    <th class="text-left">Status</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($logs as $log)
                <tr class="border-b border-white/5 hover:bg-white/10 transition">

                    <td class="py-3">
                        <span class="text-emerald-400">
                            {{ $log->machine->codigo }}
                        </span>
                    </td>

                    <td>{{ $log->metodo }}</td>

                    <td class="truncate max-w-xs">{{ $log->endpoint }}</td>

                    <td>{{ $log->status_code }}</td>

                    <td class="text-right">
                        <a href="{{ route('admin.logs.show', $log->id) }}"
                           class="text-cyan-400 hover:underline">
                            Ver
                        </a>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>

    </div>

</div>

@endsection
