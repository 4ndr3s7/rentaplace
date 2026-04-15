<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ContractController maneja la lógica de alquileres y firmas.
 */
class ContractController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Limitar la visibilidad: inquilinos solo ven los suyos, 
        // dueños ven los asociados a sus propiedades.
        if ($user->role === 'tenant') {
            $contracts = Contract::with('property')->where('tenant_id', $user->id)->get();
        } elseif ($user->role === 'owner') {
            $contracts = Contract::with('property')->whereHas('property', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->get();
        } else {
            $contracts = Contract::with('property')->get();
        }

        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        $properties = Property::all();
        return view('contracts.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        // REGLA DE NEGOCIO: Validación estricta de solapamiento para evitar que 
        // un inmueble se subalquile en las mismas fechas.
        $overlap = Contract::where('property_id', $request->property_id)
            ->whereIn('status', ['pending', 'active'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })->exists();

        if ($overlap) {
            return back()->withErrors(['dates' => 'El inmueble ya tiene un contrato activo o pendiente en estas fechas.'])->withInput();
        }

        Contract::create([
            'property_id' => $request->property_id,
            'tenant_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'active',
        ]);

        return redirect()->route('contracts.index')->with('success', 'Contrato creado exitosamente.');
    }

    public function show(Contract $contract)
    {
        $contract->load(['property.user', 'tenant']);
        return view('contracts.show', compact('contract'));
    }

    public function finalize(Request $request, Contract $contract)
    {
        $isEarly = now()->lt($contract->end_date);

        if ($isEarly) {
            $request->validate([
                'penalty_notes' => 'required|string',
                'penalty_amount' => 'required|numeric|min:0',
            ], [
                'penalty_notes.required' => 'Las observaciones son obligatorias al finalizar anticipadamente.',
                'penalty_amount.required' => 'La multa es obligatoria al finalizar anticipadamente.',
            ]);
        }

        $contract->update([
            'status' => 'finished',
            'penalty_notes' => $request->penalty_notes,
            'penalty_amount' => $request->penalty_amount,
        ]);

        return redirect()->route('contracts.index')->with('success', 'Contrato finalizado.');
    }
}
