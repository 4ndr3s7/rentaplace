@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-6">Inmuebles Disponibles para Tomar</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                @forelse($properties as $property)
                    <div class="border rounded-lg overflow-hidden shadow-sm flex flex-col">
                        @if($property->images->count())
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" alt="Imagen de {{ $property->address }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">Sin imagen</div>
                        @endif
                        
                        <div class="p-4 flex-1 flex flex-col">
                            <h3 class="font-bold text-lg mb-2">{{ $property->address }}</h3>
                            <p class="text-indigo-700 font-bold mb-2">Precio: ${{ number_format($property->price, 2) }} / mes</p>
                            <p class="text-sm text-gray-600">Habitaciones: {{ $property->rooms }}</p>
                            <p class="text-sm text-gray-600">Estrato: {{ $property->stratum }}</p>
                            <p class="text-sm text-gray-600 mb-4">Mascotas: {{ $property->pets_allowed ? 'Sí' : 'No' }}</p>
                            
                            <div class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center">
                                <a href="{{ route('properties.show', $property) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Ver Detalles</a>
                                <a href="{{ route('contracts.create', ['property_id' => $property->id]) }}" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Tomar Inmueble</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <p>No hay inmuebles disponibles en este momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
