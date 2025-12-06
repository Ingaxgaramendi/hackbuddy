@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- TÍTULO --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold flex items-center gap-3">
            <i data-lucide="user-cog" class="w-8 h-8 text-amber-400"></i>
            Editar Usuario
        </h1>

        <a href="{{ route('admin.usuarios.index') }}"
           class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-white">
            Volver
        </a>
    </div>

    {{-- FORM --}}
    <form action="{{ route('admin.usuarios.update', $usuario->id) }}"
          method="POST"
          class="bg-white/5 border border-white/10 rounded-xl p-6 space-y-6 backdrop-blur-xl">

        @csrf
        @method('PUT')

        {{-- NOMBRE --}}
        <div>
            <label class="text-white/80 text-sm">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $usuario->name) }}"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white">
            @error('name')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div>
            <label class="text-white/80 text-sm">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email', $usuario->email) }}"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white">
            @error('email')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- PASSWORD (opcional) --}}
        <div>
            <label class="text-white/80 text-sm">Nueva contraseña (opcional)</label>
            <input type="password" name="password"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white">

            @error('password')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror

            <p class="text-white/40 text-xs mt-1">Déjalo vacío si no deseas cambiarla.</p>
        </div>

        {{-- CONFIRMAR --}}
        <div>
            <label class="text-white/80 text-sm">Confirmar contraseña</label>
            <input type="password" name="password_confirmation"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white">
        </div>

        {{-- ADMIN --}}
        <div class="flex items-center gap-3 mt-2">
            <input type="checkbox" name="is_admin" value="1"
                   class="w-5 h-5 rounded bg-[#1a1a1a] border-white/10 text-emerald-400"
                   {{ old('is_admin', $usuario->is_admin) ? 'checked' : '' }}>
            <span class="text-white/80">Es Administrador</span>
        </div>

 
        @error('is_admin')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror

        {{-- BOTONES --}}
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.usuarios.index') }}"
               class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white">
                Cancelar
            </a>

            <button class="px-5 py-2 bg-amber-600 hover:bg-amber-700 rounded-lg text-white shadow">
                Actualizar Usuario
            </button>
        </div>

    </form>

</div>

@endsection
