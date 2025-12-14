@extends('layouts.public')

@section('content')
<h1 class="text-4xl font-bold mb-10 text-center">
    {{ $gallery->title }}
</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    @foreach ($gallery->images as $image)
        <div class="bg-white p-2 shadow-lg border-2 border-black transform rotate-1">
            <img src="{{ asset('storage/' . $image->path) }}"
                 class="w-full h-48 object-cover">
        </div>
    @endforeach
</div>
@endsection
