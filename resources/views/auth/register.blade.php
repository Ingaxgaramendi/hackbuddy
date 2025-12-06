<x-guest-layout>
    @if ($errors->any())
        <div class="mb-4 p-3 text-red-400 bg-red-500/10 border border-red-500/30 rounded-xl">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <div class="bg-[rgba(20,20,20,0.7)] backdrop-blur-xl border border-white/10
                rounded-2xl shadow-2xl p-10">

        {{-- LOGO --}}
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600
                        flex items-center justify-center shadow-lg shadow-emerald-500/30">
                <i data-lucide="user-plus" class="w-8 h-8 text-white"></i>
            </div>

            <h1 class="mt-4 text-3xl font-semibold tracking-tight">
                Crear Cuenta
            </h1>

            <p class="text-white/40 mt-1 text-sm">
                Únete a HackBuddy y empieza a entrenar 🔥
            </p>
        </div>

        {{-- FORM --}}
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            {{-- NAME --}}
            <div>
                <label class="text-white/70 text-sm">Nombre</label>
                <input type="text" name="name" required autofocus
                       class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                              text-white px-4 py-2.5 focus:ring-2 focus:ring-emerald-400/30
                              focus:border-emerald-400/40">
            </div>

            {{-- EMAIL --}}
            <div>
                <label class="text-white/70 text-sm">Correo electrónico</label>
                <input type="email" name="email" required
                       class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                              text-white px-4 py-2.5 focus:ring-2 focus:ring-emerald-400/30
                              focus:border-emerald-400/40">
            </div>

            {{-- PASSWORD --}}
            <div>
                <label class="text-white/70 text-sm">Contraseña</label>
                <input type="password" name="password" required
                       class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                              text-white px-4 py-2.5 focus:ring-2 focus:ring-emerald-400/30
                              focus:border-emerald-400/40">
            </div>

            {{-- CONFIRM --}}
            <div>
                <label class="text-white/70 text-sm">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required
                       class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                              text-white px-4 py-2.5 focus:ring-2 focus:ring-emerald-400/30
                              focus:border-emerald-400/40">
            </div>

            {{-- BOTÓN --}}
            <button
                class="w-full py-3 rounded-xl text-white font-medium text-center
                       bg-gradient-to-r from-emerald-500 to-teal-600
                       hover:from-emerald-600 hover:to-teal-700
                       shadow-lg shadow-emerald-500/30 transition-all">
                Crear Cuenta
            </button>

        </form>

        {{-- Login Link --}}
        <p class="mt-6 text-center text-white/40 text-sm">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" class="text-emerald-400 hover:underline">
                Inicia sesión aquí
            </a>
        </p>

    </div>

</x-guest-layout>
