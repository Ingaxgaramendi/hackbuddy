@php
    $layout = Auth::user()->is_admin ? 'layouts.admin' : 'layouts.user';
@endphp

@extends($layout)

@section('content')

<div class="min-h-screen flex flex-col items-center py-16 px-4">

    {{-- HEADER --}}
    <div class="text-center mb-10">
        <h2 class="text-white text-4xl font-bold tracking-tight">
            Mi Perfil
        </h2>
        <p class="text-white/50 mt-2 text-lg">
            Gestiona tu información personal y seguridad de tu cuenta.
        </p>
    </div>

    {{-- CONTENEDOR CENTRAL --}}
    <div class="w-full max-w-3xl flex flex-col gap-10">

        {{-- INFORMACIÓN PERSONAL --}}
        <div class="bg-[rgba(30,30,30,0.6)] backdrop-blur-2xl rounded-2xl
                    border border-white/10 shadow-2xl p-10">
            <h3 class="text-2xl font-semibold text-white mb-6">Información Personal</h3>
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- CONTRASEÑA --}}
        <div class="bg-[rgba(30,30,30,0.6)] backdrop-blur-2xl rounded-2xl
                    border border-white/10 shadow-2xl p-10">
            <h3 class="text-2xl font-semibold text-white mb-6">Seguridad</h3>
            @include('profile.partials.update-password-form')
        </div>

        {{-- ELIMINAR CUENTA --}}
        <div class="bg-[rgba(30,30,30,0.6)] backdrop-blur-2xl rounded-2xl
                    border border-red-500/20 shadow-2xl p-10">
            <h3 class="text-2xl font-semibold text-red-400 mb-6">Eliminar cuenta</h3>
            @include('profile.partials.delete-user-form')
        </div>

    </div>

</div>

@endsection
