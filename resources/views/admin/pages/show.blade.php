<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $page->title }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-black text-white">

    <header class="p-6 border-b border-gray-700">
        <h1 class="text-3xl font-bold">
            {{ $page->title }}
        </h1>
    </header>

    <main class="p-6 max-w-4xl mx-auto">
        <div class="prose prose-invert">
            {!! nl2br(e($page->content)) !!}
        </div>
    </main>

</body>
</html>
