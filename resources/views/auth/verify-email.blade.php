<x-guest-layout>

    <h2 class="text-2xl font-semibold mb-6 text-center">Verifica tu correo</h2>

    <p class="text-white/60 text-sm text-center mb-6">
        Te enviamos un enlace de verificación.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="text-[#00FF7F] text-center mb-4 text-sm">
            Nuevo enlace enviado.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
        @csrf

        <button class="w-full py-2 bg-[#00FF7F] text-black rounded-lg font-semibold hover:bg-[#00FF7F]/90">
            Reenviar enlace
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button class="w-full py-2 bg-red-500/80 text-white rounded-lg hover:bg-red-600 transition">
            Cerrar sesión
        </button>
    </form>

</x-guest-layout>
