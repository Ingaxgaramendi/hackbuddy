@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- TÍTULO --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold flex items-center gap-3">
            <i data-lucide="user-plus" class="w-8 h-8 text-emerald-400"></i>
            Crear Usuario
        </h1>

        <a href="{{ route('admin.usuarios.index') }}"
           class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-white">
            Volver
        </a>
    </div>

    {{-- FORMULARIO --}}
    <form action="{{ route('admin.usuarios.store') }}" method="POST"
          class="bg-white/5 border border-white/10 rounded-xl p-6 space-y-6 backdrop-blur-xl">
        @csrf

        {{-- NOMBRE --}}
        <div>
            <label class="text-white/80 text-sm">Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white
                          focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">

            @error('name')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div>
            <label class="text-white/80 text-sm">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white
                          focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/40">

            @error('email')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- PASSWORD --}}
        <div>
            <label class="text-white/80 text-sm">Contraseña</label>
            <input type="password" name="password"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white
                          focus:ring-2 focus:ring-purple-400/40 focus:border-purple-400/40">

            @error('password')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- CONFIRMAR PASSWORD --}}
        <div>
            <label class="text-white/80 text-sm">Confirmar contraseña</label>
            <input type="password" name="password_confirmation"
                   class="w-full mt-1 px-4 py-2 rounded-lg bg-[#1a1a1a] border border-white/10 text-white">
        </div>

        {{-- ¿ADMIN? --}}
        <div class="flex items-center gap-3 mt-2">
            <input type="checkbox" name="is_admin" value="1"
                   class="w-5 h-5 rounded bg-[#1a1a1a] border-white/10 text-emerald-400"
                   {{ old('is_admin') ? 'checked' : '' }}>
            <span class="text-white/80">Convertir en Administrador</span>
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

            <button class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white shadow">
                Crear Usuario
            </button>
        </div>

    </form>

</div>

@endsection
