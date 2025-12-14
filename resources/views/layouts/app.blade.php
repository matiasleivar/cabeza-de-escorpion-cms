<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $page->title ?? 'Cabeza de Escorpión' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white">

    <!-- Header público -->
    <header class="p-6 border-b border-gray-700">
        <h1 class="text-2xl font-bold">
            Cabeza de Escorpión
        </h1>
    </header>

    <!-- Contenido -->
    <main class="max-w-4xl mx-auto p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="p-6 text-center text-gray-400 text-sm">
        © {{ date('Y') }} Cabeza de Escorpión
    </footer>

</body>
</html>
