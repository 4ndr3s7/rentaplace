<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

        $properties = $query->with('images')->get();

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
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $property = Property::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'rooms' => $request->rooms,
            'stratum' => $request->stratum,
            'pets_allowed' => $request->has('pets_allowed'),
            'price' => $request->price,
        ]);

        // Procesar imágenes si se subieron
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('properties.index')->with('success', 'Inmueble creado con éxito.');
    }

    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }

    public function destroy(Property $property)
    {
        // Cargar imágenes relacionadas
        $property->load('images');

        // Verificar que el usuario sea el propietario o admin
        if (Auth::id() !== $property->user_id && Auth::user()->role !== 'admin') {
            return redirect()->route('properties.index')->with('error', 'No tienes permiso para eliminar este inmueble.');
        }

        // Eliminar imágenes físicas y registros
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        // Eliminar el inmueble
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Inmueble eliminado con éxito.');
    }
}
