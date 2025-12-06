<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>HackBuddy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#0B0E11] text-gray-200 flex">

    {{-- === SIDEBAR === --}}
    <aside id="sidebar"
        class="fixed top-0 left-0 h-screen bg-[#1A1D21]/60 backdrop-blur-xl
               border-r border-white/10 transition-all duration-300 flex flex-col
               w-[240px] z-40">

        {{-- === LOGO (ICONO SIEMPRE VISIBLE) === --}}
        <div class="p-6 flex items-center">

            {{-- ICONO DEL LOGO (NO SE OCULTA JAMÁS) --}}
            <div class="flex items-center justify-center w-10">
                <i data-lucide="shield" class="w-7 h-7 text-[#00B4D8]"></i>
            </div>

            {{-- TEXTO (SE OCULTA AL MINIMIZAR) --}}
            <span id="logo-text"
                  class="text-lg ml-3 whitespace-nowrap transition-all duration-300">
                HackBuddy
            </span>

            {{-- BOTÓN DE MINIMIZAR --}}
            <button id="toggleSidebar"
                class="ml-auto p-1 rounded-md hover:bg-white/10 transition">
                <i data-lucide="chevron-left" id="toggleIcon" class="w-5 h-5"></i>
            </button>
        </div>

        {{-- === MENÚ === --}}
        <nav id="menu" class="flex-1 mt-4 space-y-2 px-3">

            @php
                $items = [
                    ['icon' => 'home', 'label' => 'Inicio', 'url' => route('dashboard')],
                    ['icon' => 'target', 'label' => 'Simulaciones', 'url' => route('simulaciones.index')],
                    ['icon' => 'clock', 'label' => 'Historial', 'url' => '/historial'],

                    ['icon' => 'brain', 'label' => 'Tests IA', 'url' => route('tests.generar')],
                    ['icon' => 'user', 'label' => 'Perfil', 'url' => route('profile.edit')],
                ];
            @endphp

            @foreach ($items as $item)
            <a href="{{ $item['url'] }}"
               class="flex items-center gap-4 px-3 py-3 rounded-lg hover:bg-white/10 transition">

                {{-- ÍCONO — SIEMPRE VISIBLE --}}
                <div class="flex items-center justify-center w-10">
                    <i data-lucide="{{ $item['icon'] }}" class="w-6 h-6"></i>
                </div>

                {{-- TEXTO — PUEDE OCULTARSE --}}
                <span class="menu-text transition-all duration-300">
                    {{ $item['label'] }}
                </span>

            </a>
            @endforeach

        </nav>

        {{-- === LOGOUT === --}}
        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-white/10">
            @csrf
            <button class="flex items-center gap-4 px-3 py-3 text-red-400
                           hover:bg-red-400/10 rounded-lg w-full">

                <div class="flex items-center justify-center w-10">
                    <i data-lucide="log-out" class="w-6 h-6"></i>
                </div>

                <span class="menu-text">Cerrar sesión</span>
            </button>
        </form>

    </aside>


    {{-- === MAIN SE AJUSTA AUTOMÁTICO === --}}
    <main id="mainContent"
          class="flex-1 ml-[240px] transition-all duration-300 p-6 min-h-screen">
        @yield('content')
    </main>


    {{-- === JS === --}}
    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('toggleSidebar');
        const toggleIcon = document.getElementById('toggleIcon');
        const main = document.getElementById('mainContent');
        const menuTexts = document.querySelectorAll('.menu-text');
        const logoText = document.getElementById('logo-text');

        let minimized = false;

        toggle.addEventListener('click', () => {
            minimized = !minimized;

            if (minimized) {
                sidebar.style.width = "80px";
                main.style.marginLeft = "80px";
                toggleIcon.setAttribute("data-lucide", "chevron-right");

                // OCULTAR TEXTOS
                menuTexts.forEach(t => t.classList.add("hidden"));
                logoText.classList.add("hidden");

            } else {
                sidebar.style.width = "240px";
                main.style.marginLeft = "240px";
                toggleIcon.setAttribute("data-lucide", "chevron-left");

                // MOSTRAR TEXTOS
                menuTexts.forEach(t => t.classList.remove("hidden"));
                logoText.classList.remove("hidden");
            }

            lucide.createIcons();
        });
    </script>

</body>
</html>
