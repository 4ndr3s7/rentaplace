@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center text-sm text-gray-500 mb-6">
            <a href="{{ route('panel') }}" class="hover:text-indigo-600 transition">Mi Panel</a>
            <svg class="w-4 h-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-medium">{{ $property->address }}</span>
        </nav>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Galería de imágenes -->
            @if($property->images->count())
                <div class="grid grid-cols-1 {{ $property->images->count() > 1 ? 'md:grid-cols-2' : '' }} gap-1">
                    @foreach($property->images as $index => $image)
                        <div class="{{ $index === 0 && $property->images->count() > 1 ? 'md:row-span-2' : '' }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 alt="Imagen {{ $index + 1 }} de {{ $property->address }}"
                                 class="w-full h-64 {{ $index === 0 && $property->images->count() > 1 ? 'md:h-full' : '' }} object-cover">
                        </div>
                    @endforeach
                </div>
            @else
                <div class="w-full h-72 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <p class="text-gray-400 mt-2">Sin imágenes disponibles</p>
                    </div>
                </div>
            @endif

            <!-- Contenido -->
            <div class="p-6 sm:p-8">
                <!-- Encabezado -->
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $property->address }}</h1>
                        <p class="text-gray-500 mt-1">Inmueble publicado</p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-extrabold text-indigo-600">${{ number_format($property->price, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-400">por mes</p>
                    </div>
                </div>

                <!-- Características -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                        <svg class="w-8 h-8 text-indigo-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                        <p class="text-2xl font-bold text-gray-900">{{ $property->rooms }}</p>
                        <p class="text-sm text-gray-500">Habitaciones</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                        <svg class="w-8 h-8 text-indigo-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <p class="text-2xl font-bold text-gray-900">{{ $property->stratum }}</p>
                        <p class="text-sm text-gray-500">Estrato</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100 col-span-2 sm:col-span-1">
                        @if($property->pets_allowed)
                            <span class="text-3xl">🐾</span>
                            <p class="text-lg font-bold text-green-600 mt-1">Sí</p>
                            <p class="text-sm text-gray-500">Mascotas permitidas</p>
                        @else
                            <span class="text-3xl">🚫</span>
                            <p class="text-lg font-bold text-red-500 mt-1">No</p>
                            <p class="text-sm text-gray-500">Mascotas no permitidas</p>
                        @endif
                    </div>
                </div>

                <!-- Acciones según el rol -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    @if(Auth::user()->role === 'tenant' || Auth::user()->role === 'admin')
                        <!-- Arrendatario: Solicitar arriendo / Contrato -->
                        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-6 text-center">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">¿Te interesa este inmueble?</h3>
                            <p class="text-gray-600 mb-4">Puedes iniciar un contrato de arrendamiento para este inmueble.</p>
                            <a href="{{ route('contracts.create', ['property_id' => $property->id]) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition duration-150 inline-flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Iniciar Contrato
                            </a>
                        </div>
                    @endif

                    @if((Auth::user()->role === 'owner' && $property->user_id === Auth::id()) || Auth::user()->role === 'admin')
                        <!-- Propietario / Admin: Gestionar -->
                        <div class="flex justify-between items-center bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <div>
                                <h3 class="font-semibold text-gray-800">Gestión de Inmueble</h3>
                                <p class="text-sm text-gray-500">Eres el administrador de esta propiedad.</p>
                            </div>
                            <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este inmueble?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow">
                                    Eliminar Inmueble
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
