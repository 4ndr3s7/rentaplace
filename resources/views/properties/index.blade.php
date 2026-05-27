@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Inmuebles</h2>
        @if(Auth::user()->role === 'owner' || Auth::user()->role === 'admin')
            <a href="{{ route('properties.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Agregar Inmueble</a>
        @endif
    </div>

    @if(Auth::user()->role === 'tenant' || Auth::user()->role === 'admin')
    <form method="GET" action="{{ route('properties.index') }}" class="mb-6 flex gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Precio Min</label>
            <input type="number" name="min_price" value="{{ request('min_price') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Precio Max</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div class="flex items-end">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Filtrar</button>
        </div>
    </form>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($properties as $property)
            <div class="border rounded-lg p-4 shadow-sm">
                @if($property->images->count())
                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="Imagen de {{ $property->address }}" class="w-full h-48 object-cover rounded mb-4">
                @else
                    <div class="w-full h-48 bg-gray-100 rounded mb-4 flex items-center justify-center text-gray-500">Sin imagen</div>
                @endif
                <h3 class="font-bold text-lg">{{ $property->address }}</h3>
                <p><strong>Precio:</strong> ${{ number_format($property->price, 2) }}</p>
                <p><strong>Habitaciones:</strong> {{ $property->rooms }}</p>
                <p><strong>Estrato:</strong> {{ $property->stratum }}</p>
                <p><strong>Mascotas:</strong> {{ $property->pets_allowed ? 'Sí' : 'No' }}</p>
                @if((Auth::user()->role === 'owner' && $property->user_id === Auth::id()) || Auth::user()->role === 'admin')
                    <p class="text-sm text-gray-500 mt-2">ID Propietario: {{ $property->user_id }}</p>
                    <div class="mt-2 flex items-center gap-3">
                        <a href="{{ route('properties.edit', $property) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">Editar</a>
                        <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este inmueble?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Eliminar</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p>No se encontraron inmuebles.</p>
        @endforelse
    </div>
</div>
@endsection
