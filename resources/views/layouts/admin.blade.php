<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-black text-white min-h-screen p-4">
            <h2 class="text-xl font-bold mb-6">Administrador</h2>
            <ul class="space-y-2">
                <li><a href="/admin/" class="block hover:text-yellow-300">Dashboard</a></li>
                <li><a href="/admin/pages" class="block hover:text-yellow-300">Páginas</a></li>
                <li><a href="/admin/shows" class="block hover:text-yellow-300">Shows</a></li>
                <li><a href="{{ route('admin.galleries.index') }}" class="block hover:text-yellow-300">Galerías</a></li>
            </ul>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-10">
            @yield('content')
        </main>
    </div>

    @livewireScripts
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</body>
</html>
