@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-6">Mis Inmuebles Publicados</h2>
            
            <div class="mb-4">
                <a href="{{ route('properties.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                    + Publicar Nuevo Inmueble
                </a>
            </div>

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
                            <p class="text-gray-700 font-semibold mb-2">Precio: ${{ number_format($property->price, 2) }}</p>
                            <p class="text-sm text-gray-600">Habitaciones: {{ $property->rooms }}</p>
                            <p class="text-sm text-gray-600">Estrato: {{ $property->stratum }}</p>
                            <p class="text-sm text-gray-600 mb-4">Mascotas: {{ $property->pets_allowed ? 'Sí' : 'No' }}</p>
                            
                            <div class="mt-auto flex justify-between items-center">
                                <a href="{{ route('properties.show', $property) }}" class="text-indigo-600 hover:underline">Ver detalles</a>
                                <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este inmueble?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <p>Aún no has publicado ningún inmueble.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
