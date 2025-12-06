<section>
    <p class="text-white/60 text-sm mb-4">
        Esta acción es permanente. Tu cuenta será eliminada junto con toda tu información.
    </p>

    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6">
        @csrf
        @method('delete')

        <div>
            <label class="text-white/70 text-sm">Confirma tu contraseña</label>
            <input type="password" name="password"
                   class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                          text-white px-4 py-2.5 focus:ring-2 focus:ring-red-400/30
                          focus:border-red-400/40">
        </div>

        <button class="px-6 py-3 rounded-xl text-white font-medium
                       bg-gradient-to-r from-red-500 to-pink-600
                       hover:from-red-600 hover:to-pink-700
                       shadow-lg shadow-red-500/30 transition-all w-full">
            Eliminar cuenta
        </button>

    </form>
</section>
