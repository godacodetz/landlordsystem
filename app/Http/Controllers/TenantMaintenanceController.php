<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lease;
use App\Models\MaintenanceRequest;

class TenantMaintenanceController extends Controller
{
    // Orodhesha maintenance requests za tenant huyu
    public function index()
    {
        $tenantId = auth()->id();
        $requests = MaintenanceRequest::where('tenant_id', $tenantId)
                                      ->latest()
                                      ->get();

        return view('tenant.maintenance.index', compact('requests'));
    }

    // Fomu ya ku-submit request mpya
    public function create()
    {
        $leases = Lease::where('tenant_id', auth()->id())
                       ->where('status', 'active')
                       ->get();

        return view('tenant.maintenance.create', compact('leases'));
    }

    // Hifadhi request mpya
   public function store(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'description' => 'required|string',
        'priority' => 'required|in:low,medium,high',
    ]);

    // Pata lease inayomilikiwa na tenant huyu
    $lease = \App\Models\Lease::where('tenant_id', auth()->id())->first();

    if (!$lease) {
        return back()->with('error', 'No active lease found for you.');
    }

    // Ingiza request mpya na unit_id kutoka kwa lease
    \App\Models\MaintenanceRequest::create([
        'tenant_id'   => auth()->id(),
        'landlord_id' => $lease->property->landlord_id,
        'lease_id'    => $lease->id,
        'unit_id'     => $lease->unit_id, // Hii ndiyo muhimu sasa
        'subject'     => $request->subject,
        'title'  => $request->subject,
        'description' => $request->description,
        'priority'    => $request->priority,
        'status'      => 'pending',
        'reported_by'   => auth()->id(),
        'amount'      => '0',
    ]);

    return redirect()->route('tenant.maintenance.index')
                     ->with('success', 'Maintenance request submitted successfully.');
}


}
