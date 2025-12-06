<section>

    @if (session('status') === 'password-updated')
        <p class="text-emerald-400 mb-4">Contraseña actualizada correctamente.</p>
    @endif

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        {{-- ACTUAL --}}
        <div>
            <label class="text-white/70 text-sm">Contraseña actual</label>
            <input type="password" name="current_password"
                   class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                          text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                          focus:border-cyan-400/40">
        </div>

        {{-- NUEVA --}}
        <div>
            <label class="text-white/70 text-sm">Nueva contraseña</label>
            <input type="password" name="password"
                   class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                          text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                          focus:border-cyan-400/40">
        </div>

        {{-- CONFIRM --}}
        <div>
            <label class="text-white/70 text-sm">Confirmar contraseña</label>
            <input type="password" name="password_confirmation"
                   class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                          text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                          focus:border-cyan-400/40">
        </div>

        <button class="px-6 py-3 rounded-xl text-white font-medium
                       bg-gradient-to-r from-cyan-500 to-blue-600
                       hover:from-cyan-600 hover:to-blue-700
                       shadow-lg shadow-cyan-500/30 transition-all">
            Actualizar contraseña
        </button>
    </form>

</section>
