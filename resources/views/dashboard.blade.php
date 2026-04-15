@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 max-w-2xl mx-auto mt-10">
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-800">Bienvenido al Dashboard</h2>
        <p class="mt-4 text-gray-600">Has iniciado sesión correctamente como {{ Auth::user()->name }} (Rol: {{ Auth::user()->role }})</p>
        
        <div class="mt-8 flex justify-center space-x-4">
            <a href="{{ route('properties.index') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg shadow hover:bg-indigo-700">Ver Mis Inmuebles</a>
            <a href="{{ route('contracts.index') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg shadow hover:bg-green-700">Ver Mis Contratos</a>
        </div>
    </div>
</div>
@endsection
