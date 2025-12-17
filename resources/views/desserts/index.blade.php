@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Lista de Postres</h1>
    <a href="{{ route('desserts.create') }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">➕ Agregar Postre</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        @foreach($desserts as $dessert)
            <div class="bg-yellow-100 rounded shadow p-4 text-center">
                <img src="{{ asset('storage/' . $dessert->image_path) }}" alt="{{ $dessert->name }}" class="w-full h-48 object-cover rounded">
                <h2 class="text-lg font-bold mt-2 text-black">{{ $dessert->name }}</h2>

                <div class="flex justify-around mt-4">
                    <a href="{{ route('desserts.edit', $dessert) }}" class="text-blue-600 hover:underline">✏️ Editar</a>

                    <form action="{{ route('desserts.destroy', $dessert) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">🗑️ Eliminar</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
