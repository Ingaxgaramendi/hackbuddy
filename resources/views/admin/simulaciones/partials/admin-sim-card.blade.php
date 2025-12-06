<div class="group bg-white/5 border border-white/10 rounded-2xl p-4
            hover:bg-white/10 transition-all duration-300 shadow-lg hover:shadow-2xl">

    {{-- IMAGEN --}}
    <div class="w-full h-40 rounded-xl overflow-hidden border border-white/10 mb-4">
        @if($sim->imagen)
            <img src="{{ asset('storage/'.$sim->imagen) }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-white/40">
                <i data-lucide="image-off" class="w-10 h-10"></i>
            </div>
        @endif
    </div>

    {{-- TÍTULO --}}
    <h3 class="text-xl font-semibold mb-1">{{ $sim->titulo }}</h3>

    {{-- METADATA --}}
    <div class="flex items-center gap-3 text-sm text-white/60 mb-3">
        <span class="px-2 py-1 bg-emerald-500/20 text-emerald-300 rounded-lg text-xs uppercase">
            {{ $sim->tipo }}
        </span>

        <span class="px-2 py-1 bg-cyan-500/20 text-cyan-300 rounded-lg text-xs capitalize">
            {{ $sim->nivel }}
        </span>

        <span class="px-2 py-1 bg-white/10 text-white rounded-lg text-xs">
            VM: {{ $sim->usa_vm ? 'Sí' : 'No' }}
        </span>
    </div>

    {{-- BOTONES --}}
    <div class="flex justify-between items-center mt-4">

        {{-- VER --}}
        <a href="{{ route('admin.simulaciones.show', $sim->id) }}"
            class="text-emerald-400 hover:text-emerald-300 text-sm flex items-center gap-1">
            <i data-lucide="eye" class="w-4 h-4"></i> Ver
        </a>

        {{-- EDITAR --}}
        <a href="{{ route('admin.simulaciones.edit', $sim->id) }}"
            class="text-cyan-400 hover:text-cyan-300 text-sm flex items-center gap-1">
            <i data-lucide="pencil" class="w-4 h-4"></i> Editar
        </a>

        {{-- ELIMINAR --}}
        <form action="{{ route('admin.simulaciones.destroy', $sim->id) }}"
              method="POST"
              onsubmit="return confirm('¿Eliminar simulación?')">
            @csrf
            @method('DELETE')
            <button class="text-red-400 hover:text-red-300 text-sm flex items-center gap-1">
                <i data-lucide="trash" class="w-4 h-4"></i> Eliminar
            </button>
        </form>

    </div>

</div>
