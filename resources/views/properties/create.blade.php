@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Registrar Nuevo Inmueble</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Dirección</label>
            <input type="text" name="address" value="{{ old('address') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
        </div>
        
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Habitaciones</label>
                <input type="number" name="rooms" value="{{ old('rooms') }}" min="1" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Estrato</label>
                <input type="number" name="stratum" value="{{ old('stratum') }}" min="1" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Precio (Alquiler Mensual)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Imágenes del Inmueble</label>
            <input type="file" name="images[]" multiple accept="image/*" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            <p class="text-sm text-gray-500 mt-1">Puedes seleccionar múltiples imágenes (JPG, PNG, etc. Max 2MB por imagen)</p>
        </div>

        <div class="mb-4 flex items-center">
            <input type="checkbox" name="pets_allowed" value="1" {{ old('pets_allowed') ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
            <label class="ml-2 block text-sm text-gray-900">Se permiten mascotas</label>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Guardar Inmueble</button>
        </div>
    </form>
</div>
@endsection
