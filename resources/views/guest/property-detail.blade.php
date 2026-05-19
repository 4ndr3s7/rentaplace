<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $property->address }} - RentAPlace</title>
    <meta name="description" content="Detalle del inmueble en {{ $property->address }}. {{ $property->rooms }} habitaciones, estrato {{ $property->stratum }}, ${{ number_format($property->price, 0) }}/mes.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold text-blue-600 tracking-tight">RentAPlace</a>
                    <span class="ml-3 bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">Invitado</span>
                </div>
                <div class="flex items-center space-x-3">
                    @auth
                        <a href="{{ route('properties.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Ir a mi Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Iniciar Sesión</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow font-medium transition duration-150">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 fade-in">

        <!-- Breadcrumb -->
        <nav class="flex items-center text-sm text-gray-500 mb-6">
            <a href="{{ route('guest.properties.index') }}" class="hover:text-blue-600 transition">Inmuebles</a>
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
                        <p class="text-gray-500 mt-1">Inmueble disponible para arriendo</p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-extrabold text-blue-600">${{ number_format($property->price, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-400">por mes</p>
                    </div>
                </div>

                <!-- Características -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                        <svg class="w-8 h-8 text-blue-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                        <p class="text-2xl font-bold text-gray-900">{{ $property->rooms }}</p>
                        <p class="text-sm text-gray-500">Habitaciones</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                        <svg class="w-8 h-8 text-blue-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

                <!-- CTA para registrarse -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 text-center">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">¿Te interesa este inmueble?</h3>
                    <p class="text-gray-600 mb-4">Regístrate como arrendatario para poder firmar un contrato de arriendo.</p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition duration-150 inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            Crear cuenta gratis
                        </a>
                        <a href="{{ route('login') }}" class="bg-white hover:bg-gray-50 text-gray-700 font-medium px-6 py-3 rounded-lg border border-gray-300 transition duration-150 inline-flex items-center justify-center gap-2">
                            Ya tengo cuenta
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Volver -->
        <div class="mt-6">
            <a href="{{ route('guest.properties.index') }}" class="text-blue-600 hover:text-blue-800 font-medium transition inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Volver al listado
            </a>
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
