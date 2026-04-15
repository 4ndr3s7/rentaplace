@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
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
                <h3 class="font-bold text-lg">{{ $property->address }}</h3>
                <p><strong>Precio:</strong> ${{ number_format($property->price, 2) }}</p>
                <p><strong>Habitaciones:</strong> {{ $property->rooms }}</p>
                <p><strong>Estrato:</strong> {{ $property->stratum }}</p>
                <p><strong>Mascotas:</strong> {{ $property->pets_allowed ? 'Sí' : 'No' }}</p>
                @if(Auth::user()->role === 'owner')
                    <p class="text-sm text-gray-500 mt-2">ID Propietario: {{ $property->user_id }}</p>
                @endif
            </div>
        @empty
            <p>No se encontraron inmuebles.</p>
        @endforelse
    </div>
</div>
@endsection
