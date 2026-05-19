@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Mis Contratos</h2>
        @if(Auth::user()->role === 'tenant' || Auth::user()->role === 'admin')
            <a href="{{ route('contracts.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Nuevo Contrato</a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inmueble</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inicio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($contracts as $contract)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $contract->property->address ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $contract->start_date }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $contract->end_date }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $contract->status == 'active' ? 'bg-green-100 text-green-800' : ($contract->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('contracts.show', $contract) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Ver Digital</a>

                            @if($contract->status == 'active' && (Auth::user()->role === 'owner' || Auth::user()->role === 'admin'))
                                <form action="{{ route('contracts.finalize', $contract) }}" method="POST" class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="penalty_notes_{{ $contract->id }}" class="text-sm font-medium text-gray-700">Observaciones</label>
                                        <textarea id="penalty_notes_{{ $contract->id }}" name="penalty_notes" rows="2" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="Describe el motivo de la finalización"></textarea>
                                    </div>
                                    <div>
                                        <label for="penalty_amount_{{ $contract->id }}" class="text-sm font-medium text-gray-700">Multa</label>
                                        <input id="penalty_amount_{{ $contract->id }}" type="number" name="penalty_amount" step="0.01" min="0" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="0.00">
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Seguro que deseas finalizar este contrato?')">Finalizar</button>
                                    </div>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
