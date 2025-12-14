@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    {{ isset($page) ? 'Editar Página' : 'Crear Nueva Página' }}
</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ isset($page) ? route('admin.pages.update', $page->id) : route('admin.pages.store') }}" 
      method="POST">
    @csrf
    @if(isset($page))
        @method('PUT')
    @endif

    <!-- Título -->
    <div class="mb-4">
        <label class="block font-semibold mb-1">Título</label>
        <input 
            type="text" 
            name="title" 
            class="w-full border p-2 rounded"
            value="{{ old('title', $page->title ?? '') }}"
            required
        >
    </div>

    <!-- Slug -->
    <div class="mb-4">
        <label class="block font-semibold mb-1">Slug (URL)</label>
        <input 
            type="text" 
            name="slug" 
            class="w-full border p-2 rounded"
            value="{{ old('slug', $page->slug ?? '') }}"
            required
        >
        <p class="text-sm text-gray-500 mt-1">Ejemplo: <code>nosotros</code>, <code>biografia</code></p>
    </div>

    <!-- Contenido -->
    <div class="mb-4">
        <label class="block font-semibold mb-1">Contenido</label>
        <textarea
            name="content"
            id="editor"
            rows="10"
            class="w-full border p-2 rounded"
        >{{ old('content', $page->content ?? '') }}</textarea>

    </div>

    <!-- Estado -->
    <div class="mb-4">
        <label class="block font-semibold mb-1">Estado</label>
        <select 
            name="status" 
            class="w-full border p-2 rounded"
        >
            <option value="draft" {{ old('status', $page->status ?? '') == 'draft' ? 'selected' : '' }}>
                Borrador
            </option>
            <option value="published" {{ old('status', $page->status ?? '') == 'published' ? 'selected' : '' }}>
                Publicada
            </option>
        </select>
    </div>

    <!-- Botones -->
    <div class="flex gap-3">
        <button 
            type="submit" 
            class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
            {{ isset($page) ? 'Actualizar Página' : 'Crear Página' }}
        </button>

        <a 
            href="{{ route('admin.pages.index') }}" 
            class="bg-gray-500 text-white px-5 py-2 rounded hover:bg-gray-600">
            Cancelar
        </a>
    </div>
    
    <div class="flex gap-2 mt-4">
        <a class="bg-pink-500 text-white px-5 py-2 rounded hover:bg-blue-300" href="{{ route('admin.pages.index') }}">Volver</a>
    </div>
</form>
<script>
    CKEDITOR.replace('editor');
</script>


@endsection
