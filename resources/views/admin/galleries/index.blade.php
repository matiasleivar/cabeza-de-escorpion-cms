@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Galerías</h1>

<a href="{{ route('admin.galleries.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Crear Galería
</a>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($galleries as $gallery)
        <div class="bg-white shadow rounded p-4">
            <img src="{{ asset('storage/' . $gallery->cover_image) }}"
                 class="w-full h-48 object-cover mb-3 rounded">

            <h3 class="font-bold">{{ $gallery->title }}</h3>

            <form action="{{ route('admin.galleries.destroy', $gallery) }}"
                  method="POST"
                  class="mt-3">
                @csrf
                @method('DELETE')

                <button class="text-red-600 text-sm">
                    Eliminar
                </button>
            </form>
        </div>
    @endforeach
</div>

@endsection
