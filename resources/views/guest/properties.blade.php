<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Inmuebles - RentAPlace</title>
    <meta name="description" content="Explora los inmuebles disponibles para arrendar en RentAPlace. Encuentra casas y apartamentos sin necesidad de registrarte.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
        .filter-slide { transition: max-height 0.4s ease, opacity 0.3s ease; }
        .badge { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold text-blue-600 tracking-tight">RentAPlace</a>
                    <span class="ml-3 bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-0.5 rounded-full badge">Invitado</span>
                </div>
                <div class="flex items-center space-x-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('properties.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Ir a mi Panel</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Iniciar Sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow font-medium transition duration-150">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Inmuebles Disponibles</h1>
            <p class="mt-2 text-gray-500 text-lg">Explora las opciones disponibles para arrendar. <span class="text-blue-600 font-medium">No necesitas cuenta.</span></p>
        </div>

        <!-- Info Banner -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-start gap-3">
            <svg class="w-6 h-6 text-blue-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-blue-800 font-medium">Modo de solo lectura</p>
                <p class="text-blue-600 text-sm">Estás navegando como invitado. Para firmar contratos o gestionar inmuebles, <a href="{{ route('register') }}" class="underline font-semibold hover:text-blue-800">crea una cuenta gratuita</a>.</p>
            </div>
        </div>

        <!-- Filtros de búsqueda -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-8">
            <form method="GET" action="{{ route('guest.properties.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Precio Mínimo</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                        <input type="number" name="min_price" value="{{ request('min_price') }}"
                               placeholder="0"
                               class="pl-7 w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Precio Máximo</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                        <input type="number" name="max_price" value="{{ request('max_price') }}"
                               placeholder="Sin límite"
                               class="pl-7 w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Habitaciones mín.</label>
                    <input type="number" name="rooms" value="{{ request('rooms') }}" min="1"
                           placeholder="Cualquiera"
                           class="w-full border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div class="flex items-center gap-2 pt-5">
                    <input type="checkbox" name="pets_allowed" value="1" id="pets_filter"
                           {{ request('pets_allowed') ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="pets_filter" class="text-sm font-medium text-gray-700">Acepta mascotas</label>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition duration-150">
                        <svg class="w-4 h-4 inline mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Buscar
                    </button>
                    <a href="{{ route('guest.properties.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-3 rounded-lg transition" title="Limpiar filtros">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- Contador de resultados -->
        <div class="flex items-center justify-between mb-4">
            <p class="text-gray-500 text-sm">
                <span class="font-semibold text-gray-800">{{ $properties->count() }}</span> inmueble{{ $properties->count() !== 1 ? 's' : '' }} encontrado{{ $properties->count() !== 1 ? 's' : '' }}
            </p>
        </div>

        <!-- Grid de Propiedades -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($properties as $property)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden card-hover">
                    <!-- Imagen -->
                    @if($property->images->count())
                        <div class="relative">
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}"
                                 alt="Imagen de {{ $property->address }}"
                                 class="w-full h-52 object-cover">
                            @if($property->pets_allowed)
                                <span class="absolute top-3 right-3 bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded-full shadow">🐾 Mascotas OK</span>
                            @endif
                        </div>
                    @else
                        <div class="w-full h-52 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <p class="text-gray-400 text-sm mt-1">Sin imagen</p>
                            </div>
                            @if($property->pets_allowed)
                                <span class="absolute top-3 right-3 bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded-full shadow">🐾 Mascotas OK</span>
                            @endif
                        </div>
                    @endif

                    <!-- Contenido -->
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-1">{{ $property->address }}</h3>

                        <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                {{ $property->rooms }} hab.
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                Estrato {{ $property->stratum }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <p class="text-2xl font-extrabold text-blue-600">${{ number_format($property->price, 0, ',', '.') }}<span class="text-sm font-normal text-gray-400">/mes</span></p>
                            <a href="{{ route('guest.properties.show', $property) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold transition flex items-center gap-1">
                                Ver detalle
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-500">No se encontraron inmuebles</h3>
                    <p class="text-gray-400 mt-1">Intenta ajustar los filtros de búsqueda.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} RentAPlace. Todos los derechos reservados.</p>
            <div class="flex gap-4 mt-2 sm:mt-0">
                <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="hover:text-blue-600 transition">Registrarse</a>
            </div>
        </div>
    </footer>

</body>
</html>
