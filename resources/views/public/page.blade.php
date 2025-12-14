@extends('layouts.public')

@section('title', $page->title)

@section('content')
    <section class="max-w-4xl mx-auto px-6 py-16">
        <h1 class="text-4xl font-bold mb-8">
            {{ $page->title }}
        </h1>

        <article class="prose prose-invert max-w-none">
            {!! nl2br(e($page->content)) !!}
        </article>
    </section>
@endsection
