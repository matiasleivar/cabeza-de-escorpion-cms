@extends('layouts.public')

@section('content')
<h1 class="text-3xl font-bold mb-6">Galerías</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach ($galleries as $gallery)
        <a href="{{ route('galleries.public.show', $gallery) }}"
           class="block bg-white p-4 shadow hover:rotate-[-1deg] transition">
            <img src="{{ asset('storage/'.$gallery->cover_image) }}" class="mb-3">
            <h2 class="font-bold">{{ $gallery->title }}</h2>
        </a>
    @endforeach
</div>
@endsection
