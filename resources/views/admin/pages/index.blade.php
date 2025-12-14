@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Páginas</h1>

{{-- Botón Crear --}}
<div class="mb-4">
    <a href="{{ route('admin.pages.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Nueva Página
    </a>
</div>

{{-- Mensajes --}}
@if (session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

{{-- Tabla --}}
<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto">
        <thead>
            <tr class="border-b">
                <th class="text-left p-2">Título</th>
                <th class="text-left p-2">Slug</th>
                <th class="text-left p-2">Estado</th>
                <th class="text-left p-2">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pages as $page)
                <tr class="border-b">
                    <td class="p-2">{{ $page->title }}</td>
                    <td class="p-2">{{ $page->slug }}</td>
                    <td class="p-2">
                        @if ($page->is_published)
                            <span class="text-green-600 font-semibold">Publicado</span>
                        @else
                            <span class="text-gray-500">Borrador</span>
                        @endif
                    </td>

                    <td class="p-2 flex gap-2">
                        {{-- Editar --}}
                        <a href="{{ route('admin.pages.edit', $page->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Editar
                        </a>

                        {{-- Eliminar --}}
                        <form action="{{ route('admin.pages.destroy', $page->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Seguro que deseas eliminar esta página?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">
                        No hay páginas creadas aún.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
