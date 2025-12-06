<div class="space-y-6">

    {{-- TÍTULO --}}
    <div>
        <label class="text-white/70 text-sm">Título</label>
        <input type="text" name="titulo"
               value="{{ old('titulo', $simulacion->titulo ?? '') }}"
               class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                      focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">
    </div>

    {{-- TIPO --}}
    <div>
        <label class="text-white/70 text-sm">Tipo</label>

        @php
            $tipo = old('tipo', $simulacion->tipo ?? '');
        @endphp

        <select name="tipo"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white
                   hover:bg-[#222] transition focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">

            <option value="educativa"  @selected($tipo=='educativa')>Educativa</option>
            <option value="ofensiva"   @selected($tipo=='ofensiva')>Ofensiva</option>
            <option value="defensiva"  @selected($tipo=='defensiva')>Defensiva</option>

        </select>
    </div>

    {{-- CATEGORÍA --}}
    <div>
        <label class="text-white/70 text-sm">Categoría</label>

        @php
            $categorias = [
                'Ingeniería Social',
                'Seguridad Web',
                'Criptografía',
                'Forense',
                'Análisis de Malware',
                'Pentesting',
                'Redes',
                'OSINT',
                'Cloud Security',
                'Reverse Engineering'
            ];

            $catSel = old('categoria', $simulacion->categoria ?? '');
        @endphp

        <select name="categoria"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white
                   hover:bg-[#222] transition focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">

            <option value="" disabled class="text-white/40">Selecciona una categoría</option>

            @foreach ($categorias as $cat)
                <option value="{{ $cat }}" @selected($catSel == $cat)>
                    {{ $cat }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- NIVEL --}}
    <div>
        <label class="text-white/70 text-sm">Nivel</label>

        @php
            $nivel = old('nivel', $simulacion->nivel ?? '');
        @endphp

        <select name="nivel"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white
                   hover:bg-[#222] transition focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">

            <option value="basico" @selected($nivel=='basico')>Básico</option>
            <option value="intermedio" @selected($nivel=='intermedio')>Intermedio</option>
            <option value="avanzado" @selected($nivel=='avanzado')>Avanzado</option>

        </select>
    </div>

    {{-- DESCRIPCIÓN --}}
    <div>
        <label class="text-white/70 text-sm">Descripción</label>
        <textarea name="descripcion" rows="3"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                   focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">{{ old('descripcion', $simulacion->descripcion ?? '') }}</textarea>
    </div>

    {{-- CONTENIDO TEÓRICO --}}
    <div>
        <label class="text-white/70 text-sm">Contenido Teórico</label>
        <textarea name="contenido_teorico" rows="5"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                   focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">{{ old('contenido_teorico', $simulacion->contenido_teorico ?? '') }}</textarea>
    </div>

    {{-- IMAGEN --}}
    <div>
        <label class="text-white/70 text-sm">Imagen</label>

        @if(isset($simulacion) && $simulacion->imagen)
            <img src="{{ asset('storage/' . $simulacion->imagen) }}"
                 class="w-32 h-32 object-cover rounded-lg mb-3 border border-white/10">
        @endif

        <input type="file" name="imagen"
               class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                      focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">
    </div>

    {{-- PUNTAJE MÁXIMO --}}
    <div>
        <label class="text-white/70 text-sm">Puntaje Máximo</label>
        <input type="number" name="puntaje_maximo"
               value="{{ old('puntaje_maximo', $simulacion->puntaje_maximo ?? 100) }}"
               class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                      focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">
    </div>

    {{-- USA VM --}}
    <div>
        <label class="text-white/70 text-sm">¿Usa VM?</label>

        @php
            $usaVM = old('usa_vm', $simulacion->usa_vm ?? 1);
        @endphp

        <select name="usa_vm"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white
                   hover:bg-[#222] transition focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">

            <option value="1" @selected($usaVM==1)>Sí</option>
            <option value="0" @selected($usaVM==0)>No</option>

        </select>
    </div>

    {{-- DOCKER IMAGE --}}
    <div>
        <label class="text-white/70 text-sm">Docker Image</label>
        <input type="text" name="docker_image"
               value="{{ old('docker_image', $simulacion->docker_image ?? '') }}"
               class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                      focus:ring-2 focus:ring-emerald-400/40 focus:border-emerald-400/40">
    </div>

</div>
