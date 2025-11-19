<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Payments;
use App\Models\User;

class ManagerPropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:manager']);
    }

    /**
     * Onyesha list ya properties za landlord aliye share code_id na manager
     */
    public function index(Request $request)
    {   
        $manager = auth()->user();

        // Tafuta landlord aliye na code_id sawa
        $landlord = User::where('code_id', $manager->code_id)
                        ->where('role', 'landlord')
                        ->first();

        if (!$landlord) {
            return redirect()->back()->with('error', 'No landlord assigned to you.');
        }
                        
        $query = Property::withCount('units')
            ->with(['units.tenant'])
            ->where('landlord_id', $landlord->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $properties = $query->paginate($request->get('per_page', 10));

        return view('manager.properties.index', compact('properties'));
    }

    /**
     * Return units of a property via AJAX
     */
    public function propertyUnits($propertyId)
    {
        $units = Unit::where('property_id', $propertyId)
            ->with('tenant')
            ->get();

        return response()->json($units);
    }

    /**
     * Return tenant info of a selected unit
     */
    public function unitTenant($unitId)
    {
        $unit = Unit::with('tenant')->findOrFail($unitId);

        return response()->json($unit->tenant);
    }

    /**
     * Onyesha property moja na units zake (page kamili)
     */
    public function show(Property $property)
    {
        $property->load(['units.tenant']);
        return view('manager.properties.show', compact('property'));
    }
}
