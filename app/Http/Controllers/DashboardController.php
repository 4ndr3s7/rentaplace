<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Dashboard personalizado según el rol (Admin, Owner, Tenant).
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        if ($user->role === 'owner') {
            return $this->ownerDashboard($user);
        }

        return $this->tenantDashboard($user);
    }

    /**
     * Dashboard de admin.
     */
    private function adminDashboard()
    {
        $totalProperties = Property::count();
        $totalContracts = Contract::count();
        $activeContracts = Contract::where('status', 'active')->count();
        $properties = Property::with('images', 'user')->latest()->get();

        return view('dashboard', [
            'role' => 'admin',
            'totalProperties' => $totalProperties,
            'totalContracts' => $totalContracts,
            'activeContracts' => $activeContracts,
            'properties' => $properties,
        ]);
    }

    /**
     * Dashboard de propietario.
     */
    private function ownerDashboard($user)
    {
        $properties = Property::where('user_id', $user->id)
            ->with('images', 'contracts')
            ->latest()
            ->get();

        $activeContracts = Contract::whereHas('property', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'active')->count();

        $totalEarnings = Contract::whereHas('property', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'active')
          ->join('properties', 'contracts.property_id', '=', 'properties.id')
          ->sum('properties.price');

        return view('dashboard', [
            'role' => 'owner',
            'properties' => $properties,
            'activeContracts' => $activeContracts,
            'totalEarnings' => $totalEarnings,
        ]);
    }

    /**
     * Dashboard de arrendatario.
     */
    private function tenantDashboard($user)
    {
        // Inmuebles disponibles
        $availableProperties = Property::with('images')
            ->latest()
            ->get();

        // Contratos del arrendatario
        $myContracts = Contract::where('tenant_id', $user->id)
            ->with('property.images')
            ->latest()
            ->get();

        $activeContracts = $myContracts->where('status', 'active')->count();

        return view('dashboard', [
            'role' => 'tenant',
            'availableProperties' => $availableProperties,
            'myContracts' => $myContracts,
            'activeContracts' => $activeContracts,
        ]);
    }
}
