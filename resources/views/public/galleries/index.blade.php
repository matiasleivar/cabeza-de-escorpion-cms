@extends('layouts.public')

@section('content')
    <h1 class="text-3xl font-bold mb-8">Galerías</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($galleries as $gallery)
            <a href="{{ route('public.galleries.show', $gallery) }}"
               class="block bg-white shadow-lg p-4 hover:rotate-1 transition">

                <img src="{{ asset('storage/'.$gallery->cover_image) }}"
                     class="mb-3 rounded">

                <h2 class="font-bold text-lg">
                    {{ $gallery->title }}
                </h2>
            </a>
        @endforeach
    </div>
@endsection
