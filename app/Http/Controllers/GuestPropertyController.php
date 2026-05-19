<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

/**
 * Vista de inmuebles para invitados (lectura).
 */
class GuestPropertyController extends Controller
{
    /**
     * Listado público de inmuebles.
     */
    public function index(Request $request)
    {
        $query = Property::with('images');

        // Filtros
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('rooms')) {
            $query->where('rooms', '>=', $request->rooms);
        }

        if ($request->filled('pets_allowed')) {
            $query->where('pets_allowed', true);
        }

        $properties = $query->orderBy('created_at', 'desc')->get();

        return view('guest.properties', compact('properties'));
    }

    /**
     * Detalle de inmueble.
     */
    public function show(Property $property)
    {
        $property->load('images');

        return view('guest.property-detail', compact('property'));
    }
}
