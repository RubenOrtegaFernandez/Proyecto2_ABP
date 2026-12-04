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
    <div>
        <h1>LOGIN AQUI</h1>
    </div>
    <div>
        <a href='/iniciAdministracio'>Iniciar sessió CAP ESTUDIS</a>
        <a href='/iniciConsergeria'>Iniciar sessió CONSERGE</a>
    </div>
    @stack('scripts')
</body>
</html>