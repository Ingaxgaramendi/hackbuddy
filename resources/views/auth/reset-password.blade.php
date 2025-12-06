<x-guest-layout>

    <h2 class="text-2xl font-semibold mb-6 text-center">Restablecer contraseña</h2>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="block text-sm mb-1">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}"
                   class="w-full bg-[#0F1216] border border-white/10 rounded-lg px-4 py-2 text-white"
                   required />
        </div>

        <div>
            <label class="block text-sm mb-1">Nueva contraseña</label>
            <input type="password" name="password"
                   class="w-full bg-[#0F1216] border border-white/10 rounded-lg px-4 py-2 text-white"
                   required />
        </div>

        <div>
            <label class="block text-sm mb-1">Confirmar contraseña</label>
            <input type="password" name="password_confirmation"
                   class="w-full bg-[#0F1216] border border-white/10 rounded-lg px-4 py-2 text-white"
                   required />
        </div>

        <button class="w-full py-2 bg-[#00FF7F] rounded-lg text-black font-semibold hover:bg-[#00FF7F]/90">
            Restablecer
        </button>

    </form>

</x-guest-layout>
