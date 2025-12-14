@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Crear página</h1>

<form action="{{ route('admin.pages.store') }}" method="POST">
    @csrf

    <label class="block mb-2">Título</label>
    <input type="text" name="title" class="w-full p-2 border rounded mb-4">

    <label class="block mb-2">Contenido</label>
    <textarea
        name="content"
        id="editor"
        rows="10"
        class="w-full border p-2 rounded"
    >{{ old('content', $page->content ?? '') }}</textarea>


    <label class="flex items-center gap-2 mb-4">
        <input type="checkbox" name="is_published">
        Publicar ahora
    </label>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Guardar</button>
</form>
<script>
    CKEDITOR.replace('editor');
</script>

@endsection
