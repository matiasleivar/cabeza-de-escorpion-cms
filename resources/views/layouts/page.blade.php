<x-layouts.public :title="$page->title">

    <h1 class="text-4xl font-bold mb-6">{{ $page->title }}</h1>

    <article class="prose prose-lg max-w-none text-white">
        {!! $page->content !!}
    </article>

</x-layouts.public>
