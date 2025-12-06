<x-guest-layout>

    <div class="bg-[rgba(20,20,20,0.7)] backdrop-blur-xl border border-white/10
                rounded-2xl shadow-2xl p-10">

        {{-- LOGO --}}
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600
                        flex items-center justify-center shadow-lg shadow-cyan-500/30">
                <i data-lucide="shield" class="w-8 h-8 text-white"></i>
            </div>

            <h1 class="mt-4 text-3xl font-semibold tracking-tight">
                HackBuddy
            </h1>

            <p class="text-white/40 mt-1 text-sm">
                Inicia sesión en tu cuenta
            </p>
        </div>

        {{-- FORMULARIO --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            {{-- EMAIL --}}
            <div>
                <label class="text-white/70 text-sm">Correo electrónico</label>
                <input type="email" name="email" required autofocus
                       class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                              text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                              focus:border-cyan-400/40">
            </div>

            {{-- PASSWORD --}}
            <div>
                <label class="text-white/70 text-sm">Contraseña</label>
                <input type="password" name="password" required
                       class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                              text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                              focus:border-cyan-400/40">
            </div>

            {{-- RECORDAR --}}
            <div class="flex items-center justify-between text-sm text-white/50">

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember"
                           class="accent-cyan-500 bg-white/5">
                    Recuérdame
                </label>

                <a href="{{ route('password.request') }}" class="text-cyan-400 hover:underline">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>

            {{-- BOTÓN --}}
            <button
                class="w-full py-3 rounded-xl text-white font-medium text-center
                       bg-gradient-to-r from-cyan-500 to-blue-600
                       hover:from-cyan-600 hover:to-blue-700
                       shadow-lg shadow-cyan-500/30 transition-all">
                Iniciar sesión
            </button>

        </form>

        {{-- REGISTER LINK --}}
        <p class="mt-6 text-center text-white/40 text-sm">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-cyan-400 hover:underline">
                Crear una
            </a>
        </p>

    </div>

</x-guest-layout>
