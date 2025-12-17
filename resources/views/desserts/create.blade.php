@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Agregar Nuevo Postre</h1>

    <form action="{{ route('desserts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-yellow-50 p-6 rounded shadow">
        @csrf

        <div>
            <label class="block font-semibold">Nombre del postre:</label>
            <input type="text" name="name" class="w-full border px-4 py-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Imagen:</label>
            <input type="file" name="image" class="w-full" required>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Guardar Postre
        </button>
    </form>
</div>
@endsection
