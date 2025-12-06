<div class="space-y-6">

    {{-- Título --}}
    <div>
        <label class="text-white/80 text-sm">Título de la Flag</label>
        <input type="text" name="titulo"
               value="{{ old('titulo', $flag->titulo ?? '') }}"
               class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-white">
    </div>

    {{-- Descripción --}}
    <div>
        <label class="text-white/80 text-sm">Descripción</label>
        <textarea name="descripcion" rows="3"
                  class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-white">{{ old('descripcion', $flag->descripcion ?? '') }}</textarea>
    </div>

    {{-- Puntos --}}
    <div>
        <label class="text-white/80 text-sm">Puntos</label>
        <input type="number" name="puntos"
               value="{{ old('puntos', $flag->puntos ?? 50) }}"
               class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-white">
    </div>

</div>
