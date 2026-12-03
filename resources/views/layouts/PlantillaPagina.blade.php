<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Gestión de horarios')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-[#E3F1F5]">
    <nav class="fixed top-0 left-0 right-0 h-24 z-50 w-full bg-[#FFFFFF] shadow-md">
        <div class="flex h-full items-center justify-between">
            <div class="flex flex-col px-20 gap-1">
                <img></img>
                <h1 class=" text-2xl">Horari Diari</h1>
                <p class="text-sm">Consulta pública de les guardies d'avui</p>
            </div>
            <div class="flex items-center ml-auto gap-6 px-10">
                <h2>Curs 2026-2027</h2>
                <a href='/iniciarSessio'>Iniciar sessió</a>
            </div>
        <div>
    </nav>
    <div class="pt-26 left-10 items-center">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>