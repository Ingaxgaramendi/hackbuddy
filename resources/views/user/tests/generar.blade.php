@extends('layouts.user')

@section('content')

<div class="max-w-3xl mx-auto py-12">

    {{-- TÍTULO --}}
    <div class="flex items-center gap-3 mb-8">
        <i data-lucide="brain-circuit" class="w-10 h-10 text-emerald-400"></i>
        <h1 class="text-4xl font-bold text-white">Generar Test IA</h1>
    </div>

    {{-- DESCRIPCIÓN --}}
    <p class="text-white/70 mb-8 leading-relaxed">
        Genera un test personalizado basado en <span class="text-emerald-400 font-semibold">ciberseguridad</span>,
        <span class="text-emerald-400 font-semibold">hacking ético</span>,
        <span class="text-emerald-400 font-semibold">ataques web</span> y más.
        Selecciona el tema, nivel de dificultad y cantidad de preguntas.
    </p>

    {{-- FORMULARIO --}}
    <form action="{{ route('tests.ia.generar') }}" method="POST"
          class="bg-white/5 border border-white/10 rounded-xl p-8 backdrop-blur-xl space-y-6">
        @csrf

        {{-- TEMA --}}
        <div>
            <label class="text-white font-semibold text-lg flex items-center gap-2 mb-2">
                <i data-lucide="bookmark" class="w-5 h-5 text-emerald-400"></i>
                Tema del Test
            </label>

            <select name="tema"
                    class="w-full bg-[#111418] text-white border border-white/10 rounded-lg p-3">
                <option value="SQL Injection">SQL Injection</option>
                <option value="XSS (Cross-Site Scripting)">XSS (Cross-Site Scripting)</option>
                <option value="CSRF">CSRF</option>
                <option value="Seguridad en Bases de Datos">Seguridad en Bases de Datos</option>
                <option value="Pentesting Web">Pentesting Web</option>
                <option value="Red Teaming Básico">Red Teaming Básico</option>
                <option value="Análisis de Vulnerabilidades">Análisis de Vulnerabilidades</option>
                <option value="Criptografía Básica">Criptografía Básica</option>
                <option value="Amenazas y Malware">Amenazas y Malware</option>
                <option value="OWASP Top 10">OWASP Top 10</option>
                <option value="Linux Basics for Hackers">Linux Basics for Hackers</option>
                <option value="Networking para Ciberseguridad">Networking</option>
            </select>
        </div>

        {{-- DIFICULTAD --}}
        <div>
            <label class="text-white font-semibold text-lg flex items-center gap-2 mb-2">
                <i data-lucide="gauge" class="w-5 h-5 text-emerald-400"></i>
                Nivel de Dificultad
            </label>

            <select name="dificultad"
                    class="w-full bg-[#111418] text-white border border-white/10 rounded-lg p-3">
                <option value="fácil">Fácil</option>
                <option value="medio">Medio</option>
                <option value="difícil">Difícil</option>
                <option value="experto">Experto 🧠🔥</option>
            </select>
        </div>

        {{-- CANTIDAD --}}
        <div>
            <label class="text-white font-semibold text-lg flex items-center gap-2 mb-2">
                <i data-lucide="list-checks" class="w-5 h-5 text-emerald-400"></i>
                Cantidad de Preguntas
            </label>

            <select name="cantidad"
                    class="w-full bg-[#111418] text-white border border-white/10 rounded-lg p-3">
                <option value="3">3 Preguntas</option>
                <option value="5">5 Preguntas</option>
                <option value="8">8 Preguntas</option>
                <option value="10">10 Preguntas</option>
            </select>
        </div>

        {{-- BOTÓN --}}
        <button type="submit"
                class="w-full py-3 text-lg font-semibold rounded-xl
                       bg-gradient-to-r from-emerald-500 to-teal-600
                       hover:from-emerald-600 hover:to-teal-700
                       text-white shadow-lg transition">
            Generar Test con IA 🚀
        </button>

    </form>
</div>

@endsection
