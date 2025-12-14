 @extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    Editor de bloques - {{ $page->title }}
</h1>

<button wire:click="addBlock('text')" 
        class="bg-blue-600 text-white px-3 py-1 rounded">
    Añadir texto
</button>

<button wire:click="addBlock('image')" 
        class="bg-indigo-600 text-white px-3 py-1 rounded">
    Añadir imagen
</button>

<button wire:click="addBlock('gallery')" 
        class="bg-teal-600 text-white px-3 py-1 rounded">
    Añadir galería
</button>

<button wire:click="addBlock('video')" 
        class="bg-yellow-600 text-black px-3 py-1 rounded">
    Añadir video
</button>

<hr class="my-4">

@foreach ($blocks as $index => $block)
    <div class="p-4 border mb-4 rounded bg-white">
        <h2 class="font-bold mb-2">Bloque: {{ $block['type'] }}</h2>

        @include('admin.pages.blocks.'.$block['type'])
    </div>
@endforeach

<button wire:click="save"
        class="bg-green-600 text-white px-4 py-2 rounded">
    Guardar página
</button>

@endsection
