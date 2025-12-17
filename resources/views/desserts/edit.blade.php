@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Editar Postre</h1>

    <form action="{{ route('desserts.update', $dessert) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-yellow-50 p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold">Nombre del postre:</label>
            <input type="text" name="name" value="{{ $dessert->name }}" class="w-full border px-4 py-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Imagen actual:</label>
            <img src="{{ asset('storage/' . $dessert->image_path) }}" alt="Imagen" class="w-48 h-32 object-cover rounded mb-2">
        </div>

        <div>
            <label class="block font-semibold">Cambiar imagen (opcional):</label>
            <input type="file" name="image" class="w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Actualizar Postre
        </button>
    </form>
</div>
@endsection
