<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;

class AdminUnitController extends Controller
{
    public function index()
    {
        $units = Unit::with(['property', 'property.landlord', 'tenant'])->get();
        $landlords = User::where('role', 'landlord')->get();

        return view('admin.units.index', compact('units','landlords'));
    }

    public function store(Request $request)
    {
        $request->merge(['is_occupied' => $request->has('is_occupied') ? 1 : 0]);

        $request->validate([
            'unit_number' => 'required|string|max:50|unique:units,unit_number,NULL,id,property_id,'.$request->property_id,
            'tenant_id' => 'nullable|exists:users,id',
            'rent_amount' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'is_occupied' => 'required|boolean',
            'property_id' => 'required|exists:properties,id',
        ]);

        $property = Property::findOrFail($request->property_id);

        // Count only non-deleted units
        $currentUnits = $property->units()->whereNull('deleted_at')->count();

        if($property->units()->count() >= $property->max_units){
            return response()->json(['message' => 'Max units reached for this property.'], 422);
        }

        $property->units()->create($request->only('unit_number','tenant_id','rent_amount','deposit_amount','is_occupied'));

        return response()->json(['message' => 'Unit added successfully']);
    }

    public function update(Request $request, Unit $unit)
    {
        $request->merge(['is_occupied' => $request->has('is_occupied') ? 1 : 0]);

        $request->validate([
            'unit_number' => 'required|string|max:50|unique:units,unit_number,'.$unit->id.',id,property_id,'.$request->property_id,
            'tenant_id' => 'nullable|exists:users,id',
            'rent_amount' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'is_occupied' => 'required|boolean',
            'property_id' => 'required|exists:properties,id',
        ]);

        $unit->update($request->only('unit_number','tenant_id','rent_amount','deposit_amount','is_occupied','property_id'));

        return response()->json(['message' => 'Unit updated successfully']);
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->back()->with('success','Unit deleted successfully.');
    }

    public function getPropertiesByLandlord($id)
    {
        $properties = Property::where('landlord_id', $id)->select('id','name')->get();
        return response()->json($properties);
    }
}
