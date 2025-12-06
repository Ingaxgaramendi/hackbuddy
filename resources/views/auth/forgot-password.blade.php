<x-guest-layout>

    <h2 class="text-2xl font-semibold mb-6 text-center">Recuperar contraseña</h2>

    <p class="text-white/60 text-sm text-center mb-4">
        Ingresa tu correo y te enviaremos un enlace.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm mb-1">Correo electrónico</label>
            <input type="email" name="email"
                   class="w-full bg-[#0F1216] border border-white/10 rounded-lg px-4 py-2 text-white"
                   required />
        </div>

        <button class="w-full py-2 bg-[#00FF7F] rounded-lg text-black font-semibold hover:bg-[#00FF7F]/90">
            Enviar enlace
        </button>

        <div class="text-center text-sm mt-4">
            <a href="{{ route('login') }}" class="text-[#00FF7F] hover:underline">
                Volver al login
            </a>
        </div>

    </form>

</x-guest-layout>
