<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HackBuddy - Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#0d0d0d] text-white">

<div class="flex h-screen overflow-hidden">

    {{-- ░░ SIDEBAR FIJO ░░ --}}
    <aside id="adminSidebar"
        class="w-64 bg-[rgba(20,20,20,0.6)] backdrop-blur-xl border-r border-white/10
               flex flex-col flex-shrink-0 fixed top-0 left-0 h-full z-40">

        {{-- LOGO --}}
        <div class="flex items-center gap-3 px-6 py-6 border-b border-white/10">
            <i data-lucide="shield" class="w-7 h-7 text-emerald-400"></i>
            <span class="text-xl font-semibold">HackBuddy Admin</span>
        </div>

        {{-- MENÚ --}}
        <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto custom-scroll">

    <a href="{{ route('admin.dashboard') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition">
        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
        <span>Panel</span>
    </a>

    <a href="{{ route('admin.usuarios.index') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition">
        <i data-lucide="users" class="w-5 h-5"></i>
        <span>Usuarios</span>
    </a>

    <a href="{{ route('admin.simulaciones.index') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition">
        <i data-lucide="terminal" class="w-5 h-5"></i>
        <span>Simulaciones</span>
    </a>


    <a href="{{ route('admin.maquinas.index') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition">
        <i data-lucide="server" class="w-5 h-5"></i>
        <span>Máquinas</span>
    </a>

    <a href="{{ route('admin.tests.index') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition">
        <i data-lucide="file-text" class="w-5 h-5"></i>
        <span>Tests</span>
    </a>

    <a href="{{ route('admin.logs.index') }}"
        class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition">
        <i data-lucide="list-tree" class="w-5 h-5"></i>
        <span>Logs</span>
    </a>

</nav>


        {{-- LOGOUT --}}
        <form class="px-4 pb-6" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex items-center gap-3 px-4 py-2 w-full rounded-lg
                           bg-red-600/20 hover:bg-red-600/30 text-red-400 transition">
                <i data-lucide="log-out" class="w-5 h-5"></i>
                Cerrar sesión
            </button>
        </form>
    </aside>

    {{-- ░░ MAIN SCROLLING ░░ --}}
    <main class="flex-1 ml-64 h-screen overflow-y-auto p-8 custom-scroll">
        @yield('content')
    </main>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
