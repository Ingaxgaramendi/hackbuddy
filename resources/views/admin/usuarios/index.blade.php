@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    {{-- TITULO --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold flex items-center gap-2">
            <i data-lucide="users" class="w-8 h-8 text-emerald-400"></i>
            Usuarios
        </h1>

        <a href="{{ route('admin.usuarios.create') }}"
           class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow transition">
            + Nuevo Usuario
        </a>
    </div>

    {{-- FILTROS --}}
    <form method="GET" class="bg-white/5 border border-white/10 p-6 rounded-xl mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            {{-- BUSCAR --}}
            <div>
                <label class="text-white/60 text-sm">Buscar</label>
                <input type="text" name="search"
                       placeholder="Nombre o email..."
                       value="{{ request('search') }}"
                       class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white">
            </div>

            {{-- FILTRO ROL --}}
            <div>
                <label class="text-white/60 text-sm">Rol</label>
                <select name="rol"
                        class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white">
                    <option value="todos">Todos</option>
                    <option value="admin" {{ request('rol')=='admin' ? 'selected' : '' }}>Administradores</option>
                    <option value="user"  {{ request('rol')=='user' ? 'selected' : '' }}>Usuarios</option>
                </select>
            </div>

            {{-- ORDEN --}}
            <div>
                <label class="text-white/60 text-sm">Ordenar por</label>
                <select name="orden"
                        class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white">
                    <option value="recientes">Más recientes</option>
                    <option value="antiguos" {{ request('orden')=='antiguos' ? 'selected' : '' }}>Más antiguos</option>
                    <option value="nombre_asc" {{ request('orden')=='nombre_asc' ? 'selected' : '' }}>Nombre A-Z</option>
                    <option value="nombre_desc" {{ request('orden')=='nombre_desc' ? 'selected' : '' }}>Nombre Z-A</option>
                </select>
            </div>

            {{-- BOTÓN --}}
            <div class="flex items-end">
                <button class="w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">
                    Filtrar
                </button>
            </div>
        </div>
    </form>

    {{-- TABLA --}}
    <div class="bg-white/5 border border-white/10 rounded-xl p-6">

        @if ($usuarios->count() == 0)
            <p class="text-center text-white/60 py-6">No hay usuarios que coincidan con los filtros.</p>
        @else

        <table class="w-full text-white">
            <thead>
                <tr class="border-b border-white/10">
                    <th class="py-3 text-left">Nombre</th>
                    <th class="py-3 text-left">Email</th>
                    <th class="py-3 text-left">Rol</th>
                    <th class="py-3 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($usuarios as $user)
                    <tr class="border-b border-white/5 hover:bg-white/10 transition">

                        <td class="py-3 font-semibold">{{ $user->name }}</td>

                        <td class="py-3 text-white/70">{{ $user->email }}</td>

                        <td class="py-3">
                            @if($user->is_admin)
                                <span class="text-emerald-400 font-semibold">Administrador</span>
                            @else
                                <span class="text-white/60">Usuario</span>
                            @endif
                        </td>

                        <td class="py-3 text-right flex justify-end gap-4">

                            {{-- EDITAR --}}
                            <a href="{{ route('admin.usuarios.edit', $user->id) }}"
                               class="text-cyan-400 hover:underline">
                                Editar
                            </a>

                            {{-- ELIMINAR --}}
                            <form action="{{ route('admin.usuarios.destroy', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Eliminar usuario?')">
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
            {{ $usuarios->links() }}
        </div>

        @endif

    </div>

</div>

@endsection
