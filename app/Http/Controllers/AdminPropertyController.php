<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\User;

class AdminPropertyController extends Controller
{
    public function index()
{
    $properties = Property::with('landlord')->latest()->paginate(10);
    $landlords = User::where('role','landlord')->get(); // Hii inafanya landlords wawe available
    return view('admin.properties.index', compact('properties','landlords'));
}


    public function create()
    {
        $landlords = User::where('role','landlord')->get();
        return view('admin.properties.create', compact('landlords'));
    }

    public function store(Request $request)
{
    $request->validate([
        'landlord_id' => 'required|exists:users,id',
        'name' => 'required|string|max:255',
        'type' => 'nullable|string|max:50',
        'max_units' => 'required|integer|min:1',
        'location' => 'nullable|string|max:255',
        'description' => 'nullable|string|max:1000',
    ]);

    Property::create([
        'landlord_id' => $request->landlord_id,
        'owner_id' => $request->landlord_id, // <-- Hapa tunachukua landlord_id kama owner_id
        'name' => $request->name,
        'type' => $request->type,
        'max_units' => $request->max_units,
        'location' => $request->location,
        'description' => $request->description,
    ]);

    return redirect()->route('admin.properties.index')->with('success','Property created successfully.');
}

public function update(Request $request, Property $property)
{
    $request->validate([
        'landlord_id' => 'required|exists:users,id',
        'name' => 'required|string|max:255',
        'type' => 'nullable|string|max:50',
        'max_units' => 'required|integer|min:1',
        'location' => 'nullable|string|max:255',
        'description' => 'nullable|string|max:1000',
    ]);

    $property->update([
        'landlord_id' => $request->landlord_id,
        'owner_id' => $request->landlord_id, // <-- update owner_id pia
        'name' => $request->name,
        'type' => $request->type,
        'max_units' => $request->max_units,
        'location' => $request->location,
        'description' => $request->description,
    ]);

    return redirect()->route('admin.properties.index')->with('success','Property updated successfully.');
}


    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('admin.properties.index')->with('success','Property deleted successfully.');
    }
    public function edit(Property $property) 
    {
         $landlords = User::where('role','landlord')->get();
         return view('admin.properties.edit', compact('property','landlords'));
    }


 public function getByLandlord($landlordId)
{
    $properties = Property::where('landlord_id', $landlordId)->select('id', 'name')->get();
    return response()->json($properties);
}



}
