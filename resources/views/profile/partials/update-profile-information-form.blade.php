<section>

    {{-- MENSAJE DE ÉXITO --}}
    @if (session('status') === 'profile-updated')
        <p class="text-emerald-400 mb-4">Información actualizada correctamente.</p>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        {{-- NOMBRE --}}
        <div>
            <label class="text-white/70 text-sm">Nombre</label>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $user->name) }}"
                   class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                          text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                          focus:border-cyan-400/40">
        </div>

        {{-- EMAIL --}}
        <div>
            <label class="text-white/70 text-sm">Correo electrónico</label>
            <input id="email" name="email" type="email"
                   value="{{ old('email', $user->email) }}"
                   class="mt-1 w-full bg-white/5 border border-white/10 rounded-lg
                          text-white px-4 py-2.5 focus:ring-2 focus:ring-cyan-400/30
                          focus:border-cyan-400/40">
        </div>

        <div class="flex items-center gap-4">
            <button class="px-6 py-3 rounded-xl text-white font-medium
                           bg-gradient-to-r f
