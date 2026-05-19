@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Firmar Nuevo Contrato</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contracts.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Inmueble Seleccionado</label>
            <select name="property_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                <option value="">Seleccione un inmueble...</option>
                @foreach($properties as $property)
                    <option value="{{ $property->id }}" {{ (old('property_id') ?? request('property_id')) == $property->id ? 'selected' : '' }}>
                        {{ $property->address }} (${{ number_format($property->price, 0, ',', '.') }}/mes)
                    </option>
                @endforeach
            </select>

        </div>
        
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Fecha de Inicio</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Fecha de Fin</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Crear y Firmar Contrato</button>
        </div>
    </form>
</div>
@endsection
