<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'owner') {
            // Propietario: ver sus inmuebles
            $properties = Property::where('user_id', $user->id)
                ->with('images')
                ->latest()
                ->get();

            return view('panel.owner', compact('properties'));
        }

        if (in_array($user->role, ['tenant', 'admin', 'guest'])) {
            // Arrendador/Admin/Invitado: ver todos los inmuebles
            $properties = Property::with('images')
                ->latest()
                ->get();

            return view('panel.tenant', compact('properties'));
        }

        return redirect()->route('properties.index');
    }
}
