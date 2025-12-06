<div class="space-y-6">

    {{-- NOMBRE --}}
    <div>
        <label class="text-white/70 text-sm">Nombre del Test</label>
        <input type="text" name="nombre"
               value="{{ old('nombre', $test->nombre ?? '') }}"
               class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                      focus:ring-2 focus:ring-emerald-400/40">
    </div>

    {{-- TIPO --}}
    <div>
        <label class="text-white/70 text-sm">Tipo de Test</label>

        <select name="tipo_test"
                class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-3 py-2 text-white
                       focus:ring-2 focus:ring-emerald-400/40">

            @php
                $tipos = ['http', 'db', 'ping', 'script', 'custom', 'log'];
            @endphp

            @foreach ($tipos as $tipo)
                <option value="{{ $tipo }}"
                    @selected(old('tipo_test', $test->tipo_test ?? '') == $tipo)>
                    {{ ucfirst($tipo) }}
                </option>
            @endforeach

        </select>
    </div>

    {{-- DESCRIPCION --}}
    <div>
        <label class="text-white/70 text-sm">Descripción</label>
        <textarea name="descripcion" rows="3"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                   focus:ring-2 focus:ring-emerald-400/40">{{ old('descripcion', $test->descripcion ?? '') }}</textarea>
    </div>

    {{-- SCRIPT --}}
    <div>
        <label class="text-white/70 text-sm">Script</label>
        <textarea name="script" rows="5"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 font-mono text-emerald-300
                   focus:ring-2 focus:ring-emerald-400/40"
            placeholder="curl http://localhost:3000/login --data 'x=1'">{{ old('script', $test->script ?? '') }}</textarea>
    </div>

    {{-- RESULTADO ESPERADO --}}
    <div>
        <label class="text-white/70 text-sm">Resultado Esperado</label>
        <textarea name="resultado_esperado" rows="2"
            class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                   focus:ring-2 focus:ring-emerald-400/40">{{ old('resultado_esperado', $test->resultado_esperado ?? '') }}</textarea>
    </div>

    {{-- PUNTOS --}}
    <div>
        <label class="text-white/70 text-sm">Puntos otorgados</label>
        <input type="number" name="puntos"
               value="{{ old('puntos', $test->puntos ?? 10) }}"
               class="w-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-lg px-4 py-2 text-white
                      focus:ring-2 focus:ring-emerald-400/40">
    </div>

</div>
