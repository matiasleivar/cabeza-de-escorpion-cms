<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cabeza de Escorpión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-900 text-neutral-100">

<header class="p-6 border-b border-neutral-700">
    <nav class="flex gap-6 text-sm uppercase tracking-widest">
        <a href="/" class="hover:text-yellow-400">Inicio</a>
        <a href="/galerias" class="hover:text-yellow-400">Galerías</a>
    </nav>
</header>

<main class="p-10">
    @yield('content')
</main>

<footer class="p-6 text-xs text-center text-neutral-500">
    Cabeza de Escorpión © {{ date('Y') }}
</footer>

</body>
</html>
