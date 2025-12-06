<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HackBuddy - Login</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-[#0b0d0f] text-white flex items-center justify-center p-6">

    {{-- GLOW DE FONDO --}}
    <div class="absolute inset-0 opacity-40 pointer-events-none"
         style="background: radial-gradient(circle at 30% 20%, rgba(0,255,170,0.25), transparent 70%);">
    </div>

    <div class="relative w-full max-w-md">
        {{-- CONTENIDO DE LA PÁGINA --}}
        {{ $slot }}
    </div>

</body>
</html>
