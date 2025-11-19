<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lease;
use App\Models\Property;
use App\Models\User;
use App\Models\Unit;
use Carbon\Carbon;

class LeaseController extends Controller
{
    /**
     * Display all leases for the authenticated landlord
     */
    public function index()
    {
        $landlordId = auth()->id();

        $leases = Lease::with(['property', 'unit', 'tenant'])
            ->whereHas('property', fn($q) => $q->where('landlord_id', $landlordId))
            ->latest()
            ->get();

        $tenants = User::where('role', 'tenant')->get();
        $properties = Property::where('landlord_id', $landlordId)->with('units')->get();

        return view('landlord.leases.index', compact('leases', 'tenants', 'properties'));
    }

    /**
     * Return available units for a property which don't have active leases
     */
public function getUnitsByProperty(Request $request)
{
    $propertyId = $request->property_id;

    $units = Unit::where('property_id', $propertyId)
        ->whereNotNull('tenant_id')
        ->doesntHave('leases')
        ->get()
        ->map(function($u){
            return [
                'id' => $u->id,
                'unit_number' => $u->unit_number,
                'tenant_name' => optional($u->tenant)->name,
                'is_occupied' => $u->tenant_id ? true : false,
            ];
        });

    return response()->json(['units' => $units]);
}


    /**
     * Store a newly created lease
     */

    public function store(Request $request)
{
    $data = $request->validate([
        'property_id'   => 'required|exists:properties,id',
        'tenant_id'     => 'required|exists:users,id', // tenant linked to users.id
        'unit_id'       => 'required|exists:units,id',
        'start_date'    => 'required|date',
        'end_date'      => 'required|date|after:start_date',
        'rent'          => 'required|numeric',
        'contract_file' => 'nullable|file|mimes:pdf,docx,jpg,png'
    ]);

    $data['landlord_id'] = auth()->id();
    $data['status'] = 'active';

    // Handle file upload
    if ($request->hasFile('contract_file')) {
        $data['contract_file'] = $request->file('contract_file')->store('contracts', 'public');
    }

    // Save lease
    $lease = Lease::create($data);

    // Update unit occupancy and link tenant
    if ($lease->unit_id && $lease->tenant_id) {
        $unit = Unit::find($lease->unit_id);
        if ($unit) {
            $unit->tenant_id = $lease->tenant_id; // tenant_id = user_id (foreign key to users table)
            $unit->is_occupied = 1;
            $unit->status = 'active'; // ✅ New line: set status to active
            $unit->save();
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Lease created successfully',
        'lease_id' => $lease->id
    ]);
}

    /**
     * Update existing lease
     */
    public function update(Request $request, Lease $lease)
    {
        $this->authorize('update', $lease);

        $data = $request->validate([
            'end_date' => 'required|date|after:start_date',
            'rent' => 'required|numeric',
            'status' => 'required'
        ]);

        if ($request->hasFile('contract_file')) {
            $data['contract_file'] = $request->file('contract_file')->store('contracts','public');
        }

        $lease->update($data);

        // Update unit occupancy
        if ($lease->unit_id && $lease->tenant_id) {
            $unit = Unit::find($lease->unit_id);
            if ($unit) {
                $unit->tenant_id = $lease->tenant_id;
                $unit->is_occupied = $lease->status == 'active' ? 1 : 0;
                $unit->save();
            }
        }

        return back()->with('success', 'Lease updated successfully.');
    }

    /**
     * Soft delete / terminate lease
     */
    public function destroy(Request $request, Lease $lease)
    {
        if ($lease->landlord_id !== auth()->id()) {
            return response()->json(['success'=>false, 'message'=>'Unauthorized.'], 403);
        }

        // Validate termination reason
        $request->validate(['termination_reason' => 'required|string|max:1000']);

        // Check tenant balance
        $deposit = $lease->unit->deposit_amount ?? 600000;
        $tenantBalance = $lease->tenant->payments()->whereIn('status',['paid','due'])->sum('amount');
        $tenantBalance = max(0, $tenantBalance - $deposit);

        if ($tenantBalance > 0 && $lease->status === 'active') {
            return response()->json([
                'success'=>false, 
                'message'=>"Cannot terminate lease: Tenant owes Tsh ".number_format($tenantBalance)
            ]);
        }

        $lease->status = 'terminated';
        $lease->termination_reason = $request->termination_reason;
        $lease->save();

        // Free the unit
        if ($lease->unit) {
            //$lease->unit->tenant_id = null;
            $lease->unit->is_occupied = 0;
            $lease->unit->status = 'terminated'; // ✅ New line: set status to terminated
            $lease->unit->save();
        }

        $lease->delete(); // soft delete

        return response()->json(['success'=>true, 'message'=>'Lease terminated successfully.']);
    }

    /**
     * Edit lease (duration)
     */
    public function edit(Lease $lease)
    {
        $properties = Property::where('landlord_id', auth()->id())->get();
        $units = Unit::where('property_id', $lease->property_id)->get();
        $tenants = User::where('role', 'tenant')->get();

        return view('landlord.leases.edit', compact('lease','properties','units','tenants'));
    }

    /**
     * Edit unit/property assigned to lease
     */
    public function editUnit(Lease $lease)
    {
        $properties = Property::where('landlord_id', auth()->id())->get();
        $units = Unit::whereIn('property_id', $properties->pluck('id'))->get();

        return view('landlord.leases.editUnit', compact('lease','properties','units'));
    }

    public function updateUnit(Request $request, Lease $lease)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_id' => 'required|exists:units,id',
        ]);

        $unit = Unit::findOrFail($request->unit_id);
        if ($unit->property_id != $request->property_id) {
            return back()->withErrors(['unit_id'=>'Selected unit does not belong to selected property.']);
        }

        $lease->update([
            'property_id' => $request->property_id,
            'unit_id' => $request->unit_id,
        ]);

        return redirect()->route('landlord.leases.index')->with('success','Lease unit/property updated successfully.');
    }

    /**
     * Update lease duration
     */
    public function updateDuration(Request $request, Lease $lease)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $lease->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('landlord.leases.index')->with('success','Lease duration updated successfully.');
    }
}
