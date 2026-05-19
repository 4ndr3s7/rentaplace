<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentAPlace - Tu Próximo Hogar</title>
    <meta name="description" content="RentAPlace: la plataforma más sencilla para conectar propietarios con arrendatarios. Explora inmuebles disponibles sin necesidad de registro.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .float-animation { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-extrabold text-blue-600 tracking-tight">RentAPlace</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('guest.properties.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">
                        <svg class="w-4 h-4 inline mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Explorar Inmuebles
                    </a>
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

    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-16">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Encuentra y gestiona</span>
                            <span class="block text-blue-600 xl:inline">tu inmueble ideal</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            La plataforma más sencilla y segura para conectar propietarios con arrendatarios. Administra tus inmuebles y firma contratos digitales en minutos.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start gap-3">
                            <div class="rounded-md shadow">
                                <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10 transition duration-150">
                                    Comenzar ahora
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0">
                                <a href="{{ route('guest.properties.index') }}" class="w-full flex items-center justify-center px-8 py-3 border-2 border-blue-600 text-base font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50 md:py-4 md:text-lg md:px-10 transition duration-150">
                                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Explorar como invitado
                                </a>
                            </div>
                        </div>
                        <p class="mt-3 text-sm text-gray-400">
                            ✨ No necesitas cuenta para ver los inmuebles disponibles
                        </p>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-gray-100 flex items-center justify-center">
            <!-- Illustration / Empty State aesthetic -->
            <div class="p-8 text-center float-animation">
                <svg class="mx-auto h-48 w-48 text-blue-400 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <div class="mt-4 text-gray-400 font-semibold text-lg">Tu próximo paso está aquí</div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900">Roles del sistema</h2>
                <p class="mt-2 text-gray-500">Cada usuario tiene permisos específicos según su rol</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Invitado -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Invitado</h3>
                    <p class="text-gray-500 text-sm">Solo lectura. Puede explorar y ver los inmuebles disponibles sin crear cuenta.</p>
                    <span class="inline-block mt-3 bg-amber-50 text-amber-700 text-xs font-semibold px-2 py-1 rounded-full">Sin registro</span>
                </div>
                <!-- Arrendatario -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Arrendatario</h3>
                    <p class="text-gray-500 text-sm">Busca inmuebles, filtra por precio y firma contratos de arriendo.</p>
                    <span class="inline-block mt-3 bg-green-50 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">tenant</span>
                </div>
                <!-- Propietario -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Propietario</h3>
                    <p class="text-gray-500 text-sm">Publica y administra inmuebles, gestiona contratos con arrendatarios.</p>
                    <span class="inline-block mt-3 bg-blue-50 text-blue-700 text-xs font-semibold px-2 py-1 rounded-full">owner</span>
                </div>
                <!-- Admin -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Administrador</h3>
                    <p class="text-gray-500 text-sm">Control total del sistema. Gestiona usuarios, inmuebles y contratos.</p>
                    <span class="inline-block mt-3 bg-purple-50 text-purple-700 text-xs font-semibold px-2 py-1 rounded-full">admin</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} RentAPlace. Todos los derechos reservados.</p>
            <div class="flex gap-4 mt-2 sm:mt-0">
                <a href="{{ route('guest.properties.index') }}" class="hover:text-blue-600 transition">Explorar</a>
                <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="hover:text-blue-600 transition">Registrarse</a>
            </div>
        </div>
    </footer>
</body>
</html>
