<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:landlord']);
    }

    // 📄 LIST + SEARCH + INCLUDE SOFT DELETED
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $perPage = (int) $request->get('per_page', 10);
        $showTrashed = $request->get('trashed', false);

        $query = Property::query()
            ->where('landlord_id', auth()->id());

        // kama anataka kuona zilizofutwa
        if ($showTrashed) {
            $query->onlyTrashed();
        }

        $properties = $query
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('location', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->appends($request->except('page'));

        return view('landlord.properties.index', compact('properties', 'q', 'perPage', 'showTrashed'));
    }

    // ➕ CREATE VIEW
    public function create()
    {
        return view('landlord.properties.create', [
            'property' => new Property()
        ]);
    }

    // 💾 STORE NEW PROPERTY
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'notes'    => 'nullable|string|max:2000',
        ]);

        $data['landlord_id'] = auth()->id();
        $data['owner_id'] = auth()->id();

        Property::create($data);

        return redirect()
            ->route('landlord.properties.index')
            ->with('success', 'Property created successfully.');
    }

    // 👁️ SHOW PROPERTY DETAILS
    public function show(Property $property)
    {
        if ($property->landlord_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $property->load(['units.tenant.user', 'units.leases', 'units.payments']);

        return view('landlord.properties.show', compact('property'));
    }

    // ✏️ EDIT PROPERTY
    public function edit(Property $property)
    {
        if ($property->landlord_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $units = $property->units;
        return view('landlord.properties.edit', compact('property', 'units'));
    }

    // 🔄 UPDATE PROPERTY
    public function update(Request $request, Property $property)
    {
        if ($property->landlord_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'notes'    => 'nullable|string|max:2000',
        ]);

        $property->update($data);

        return redirect()
            ->route('landlord.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    // 🗑️ SOFT DELETE
    public function destroy(Property $property)
    {
        if ($property->landlord_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $property->delete();

        return redirect()
            ->route('landlord.properties.index')
            ->with('success', 'Property moved to trash.');
    }

    // ♻️ RESTORE SOFT DELETED
    public function restore($id)
    {
        $property = Property::onlyTrashed()
            ->where('landlord_id', auth()->id())
            ->findOrFail($id);

        $property->restore();

        return redirect()
            ->route('landlord.properties.index')
            ->with('success', 'Property restored successfully.');
    }

    // ❌ PERMANENT DELETE
    public function forceDelete($id)
    {
        $property = Property::onlyTrashed()
            ->where('landlord_id', auth()->id())
            ->findOrFail($id);

        $property->forceDelete();

        return redirect()
            ->route('landlord.properties.index')
            ->with('success', 'Property permanently deleted.');
    }
}
