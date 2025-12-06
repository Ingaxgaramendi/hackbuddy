<x-guest-layout>

    <h2 class="text-2xl font-semibold mb-6 text-center">Confirmar contraseña</h2>

    <p class="text-white/60 text-sm text-center mb-4">
        Por seguridad, ingresa tu contraseña.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm mb-1">Contraseña</label>
            <input type="password" name="password"
                   class="w-full bg-[#0F1216] border border-white/10 rounded-lg px-4 py-2 text-white"
                   required />
        </div>

        <button class="w-full py-2 bg-[#00FF7F] rounded-lg text-black font-semibold hover:bg-[#00FF7F]/90">
            Confirmar
        </button>

    </form>

</x-guest-layout>
