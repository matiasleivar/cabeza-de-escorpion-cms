@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Crear Galería</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form 
    action="{{ route('admin.galleries.store') }}" 
    method="POST" 
    enctype="multipart/form-data"
>
    @csrf

    <!-- Título -->
    <div class="mb-4">
        <label class="block font-semibold mb-1">Título</label>
        <input 
            type="text" 
            name="title" 
            class="w-full border p-2 rounded"
            required
        >
    </div>

    <!-- Imagen -->
    <div class="mb-6">
        <label class="block font-semibold mb-1">Imagen</label>
        <input 
            type="file" 
            name="image" 
            class="w-full border p-2 rounded"
            required
        >
        <p class="text-sm text-gray-500 mt-1">
            JPG o PNG, máximo 4MB
        </p>
    </div>

    <button 
        type="submit" 
        class="bg-yellow-500 text-black px-6 py-2 rounded hover:bg-yellow-400"
    >
        Crear Galería
    </button>

</form>

@endsection
