<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\MaintenanceReport;
use App\Models\Lease;
use App\Models\Notification;

class MaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Orodha ya maintenances
    public function index()
    {
        $landlordId = auth()->id();

        $reports = MaintenanceReport::whereHas('property', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId)
                  ->whereNull('deleted_at');
            })
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $properties = Property::where('landlord_id', $landlordId)
            ->whereNull('deleted_at')
            ->get();

        $notifications = Notification::where('user_id', $landlordId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('landlord.maintenance.index', compact('reports', 'properties', 'notifications'));
    }

    // Fomu ya kuunda maintenance
    public function create()
    {
        $properties = Property::where('landlord_id', auth()->id())
            ->whereNull('deleted_at')
            ->with(['leases.tenant', 'leases.unit'])
            ->get();

        return view('landlord.maintenance.create', compact('properties'));
    }

    // Hifadhi maintenance mpya
    public function store(Request $request)
    {
        $landlord = auth()->user();

        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'lease_id'    => 'required|exists:leases,id',
            'title'       => 'required|string|max:255',
            'status'      => 'required|in:pending,in_progress,completed',
            'amount'      => 'nullable|numeric|min:0',
        ]);

        $lease = Lease::findOrFail($request->lease_id);

        MaintenanceReport::create([
            'property_id' => $request->property_id,
            'lease_id'    => $lease->id,
            'tenant_id'   => $lease->tenant_id,
            'unit_id'     => $lease->unit_id,
            'title'       => $request->title,
            'reported_by' => $landlord->id,
            'status'      => $request->status,
            'amount'      => $request->amount,
        ]);

        return redirect()->route('landlord.maintenance.index')
            ->with('success', 'Maintenance request created successfully.');
    }

    // Fomu ya kuhariri
    public function edit($id)
    {
        $report = MaintenanceReport::findOrFail($id);

        if ($report->property->landlord_id !== auth()->id()) abort(403);

        $properties = Property::where('landlord_id', auth()->id())
            ->whereNull('deleted_at')
            ->get();

        return view('landlord.maintenance.edit', compact('report', 'properties'));
    }

    // Hifadhi mabadiliko
    public function update(Request $request, $id)
    {
        $report = MaintenanceReport::findOrFail($id);

        if ($report->property->landlord_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'lease_id'    => 'required|exists:leases,id',
            'title'       => 'required|string|max:255',
            'status'      => 'required|in:pending,in_progress,completed',
            'amount'      => 'nullable|numeric|min:0',
        ]);

        $lease = Lease::findOrFail($request->lease_id);

        $data['tenant_id'] = $lease->tenant_id;
        $data['unit_id']   = $lease->unit_id;

        $report->update($data);

        return redirect()->route('landlord.maintenance.index')
            ->with('success', 'Maintenance report updated successfully.');
    }

    // Futa maintenance
    public function destroy($id)
    {
        $report = MaintenanceReport::findOrFail($id);
        if ($report->property->landlord_id !== auth()->id()) abort(403);
        $report->delete();

        return redirect()->route('landlord.maintenance.index')
                         ->with('success', 'Maintenance report deleted successfully.');
    }

    // AJAX: leases kwa property
    public function getPropertyLeases($propertyId)
    {
        $leases = Lease::where('property_id', $propertyId)
            ->whereNull('deleted_at')
            ->with('tenant', 'unit')
            ->get()
            ->map(function ($lease) {
                return [
                    'id' => $lease->id,
                    'tenant_name' => $lease->tenant->name ?? 'N/A',
                    'unit_name' => $lease->unit->name ?? 'N/A',
                ];
            });

        return response()->json($leases);
    }
}
