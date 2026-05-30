@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-8 max-w-3xl mx-auto border border-gray-200">
    <div class="text-center mb-8 border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-900 uppercase">Contrato de Arrendamiento Digital</h1>
        <p class="text-gray-500 mt-2">Documento Generado Referencia: #{{ str_pad($contract->id, 5, '0', STR_PAD_LEFT) }}</p>
        <span class="inline-block mt-2 px-3 py-1 text-sm font-semibold rounded-full 
            {{ $contract->status == 'activo' ? 'bg-green-100 text-green-800' : ($contract->status == 'pendiente' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
            Estado: {{ ucfirst($contract->status) }}
        </span>
    </div>

    <div class="space-y-6 text-gray-700">
        <p>
            Entre los suscritos, por una parte <strong>{{ $contract->property->user->name ?? 'El Propietario' }}</strong>, quien actúa en calidad de <strong>ARRENDADOR</strong>, 
            y por la otra <strong>{{ $contract->tenant->name ?? 'El Arrendatario' }}</strong>, quien actúa en calidad de  <strong>ARRENDATARIO</strong>, 
            se ha celebrado el presente CONTRATO DE ARRENDAMIENTO, regido por las siguientes consideraciones:
        </p>

        <div class="bg-gray-50 p-4 border rounded">
            <h3 class="text-lg font-bold mb-2">1. Objeto del Contrato</h3>
            <p>El ARRENDADOR entrega a título de arrendamiento al ARRENDATARIO el inmueble ubicado en la dirección <strong>{{ $contract->property->address }}</strong>.</p>
            <ul class="list-disc ml-6 mt-2">
                <li>Habitaciones: {{ $contract->property->rooms }}</li>
                <li>Estrato: {{ $contract->property->stratum }}</li>
                <li>Mascotas permitidas: {{ $contract->property->pets_allowed ? 'Sí' : 'No' }}</li>
            </ul>
        </div>

        <div class="bg-gray-50 p-4 border rounded">
            <h3 class="text-lg font-bold mb-2">2. Canon de Arrendamiento</h3>
            <p>El valor mensual pactado es de <strong>${{ number_format($contract->property->price, 2) }}</strong>, pagaderos en periodos anticipados.</p>
        </div>

        <div class="bg-gray-50 p-4 border rounded">
            <h3 class="text-lg font-bold mb-2">3. Vigencia</h3>
            <p>El término de duración acordado es desde el <strong>{{ $contract->start_date }}</strong> hasta el <strong>{{ $contract->end_date }}</strong>.</p>
        </div>

        @if($contract->status == 'finished' || $contract->status == 'cancelled')
        <div class="bg-red-50 p-4 border border-red-200 rounded mt-6">
            <h3 class="text-lg font-bold text-red-800 mb-2">Finalización de Contrato</h3>
            <p>Este contrato ha finalizado o sido cancelado.</p>
            @if($contract->penalty_notes)
                <p><strong>Observaciones:</strong> {{ $contract->penalty_notes }}</p>
            @endif
            @if($contract->penalty_amount)
                <p><strong>Multa / Cargo:</strong> ${{ number_format($contract->penalty_amount, 2) }}</p>
            @endif
        </div>
        @endif
        
        <div class="grid grid-cols-2 gap-8 mt-12 pt-8 border-t">
            <div class="text-center">
                <div class="border-b-2 border-gray-400 w-full mb-2 h-12"></div>
                <p class="font-bold">{{ $contract->property->user->name ?? 'El Propietario' }}</p>
                <p class="text-sm">ARRENDADOR</p>
            </div>
            <div class="text-center">
                <div class="border-b-2 border-gray-400 w-full mb-2 h-12"></div>
                <p class="font-bold">{{ $contract->tenant->name ?? 'El Arrendatario' }}</p>
                <p class="text-sm">ARRENDATARIO</p>
            </div>
        </div>
    </div>
</div>
@endsection
