@extends('layouts.public')

@section('content')
<h1>{{ $gallery->title }}</h1>

@if($gallery->cover_image)
    <img src="{{ asset('storage/'.$gallery->cover_image) }}" class="max-w-md">
@endif
@endsection
