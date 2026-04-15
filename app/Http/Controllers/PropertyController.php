<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * PropertyController se encarga del CRUD de los inmuebles (Properties).
 */
class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $query = Property::query();

        // Filtro condicional: Los propietarios solo ven sus inmuebles.
        // Los arrendatarios pueden ver todos los inmuebles disponibles.
        if ($user->role === 'owner') {
            $query->where('user_id', $user->id);
        }

        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->get();

        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'rooms' => 'required|integer|min:1',
            'stratum' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $property = Property::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'rooms' => $request->rooms,
            'stratum' => $request->stratum,
            'pets_allowed' => $request->has('pets_allowed'),
            'price' => $request->price,
        ]);

        return redirect()->route('properties.index')->with('success', 'Inmueble creado con éxito.');
    }

    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }
}
