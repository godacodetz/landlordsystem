<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Unit;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Notification;    
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Property;    
use Illuminate\Support\Str; // ✅ important fix

class LandlordInvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:landlord']);
    }

    public function index()
    {
        $landlord = auth()->user();
        $properties = $landlord->properties()->with(['units'])
            ->whereNull('deleted_at')->get();

        $propertyIds = $properties->pluck('id');

        $tenants = Tenant::with(['user', 'unit', 'leases', 'invoices'])
            ->whereIn('property_id', $propertyIds)
            ->where('landlord_id', auth()->id())
            ->get();

        $units = Unit::whereIn('property_id', $propertyIds)
            ->whereNull('deleted_at')
            ->get();

        $invoices = Invoice::where('landlord_id', $landlord->id)
            ->with(['tenant', 'unit.property'])
            ->latest()
            ->paginate(10);

        $notifications = Notification::where('user_id', $landlord->id)
            ->latest()
            ->take(10)
            ->get();

        $landlordId = auth()->id();
        $deletedInvoices = Invoice::with('tenant.user', 'tenant.unit')
            ->onlyTrashed()
            ->whereHas('tenant.unit.property', fn($q) => $q->where('landlord_id', $landlordId))
            ->get();

        $leases = Lease::with(['tenant', 'unit', 'property'])
            ->whereHas('tenant', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            })->get();

        return view('landlord.invoices.index', compact(
            'invoices',
            'properties',
            'notifications',
            'tenants',
            'units',
            'deletedInvoices',
            'leases'
        ));
    }

    public function create()
    {
        $landlordId = auth()->id();

        $units = Unit::with(['tenant', 'leases'])
            ->whereHas('tenant', fn($q) => $q->whereNotNull('user_id'))
            ->whereHas('leases', fn($q) => $q->whereNotNull('tenant_id'))
            ->whereHas('property', fn($q) => $q->where('landlord_id', $landlordId))
            ->get();

        return view('landlord.invoices.create', compact('units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'exists:tenants,user_id'],
            'lease_id'  => ['required', 'exists:leases,id'],
            'unit_id'   => ['required', 'exists:units,id'],
            'amount'    => ['required', 'numeric', 'min:0'],
            'due_date'  => ['required', 'date', 'after_or_equal:today'],
        ]);

        $lease = Lease::with('unit.property')->findOrFail($data['lease_id']);

        if ($lease->tenant_id != $data['tenant_id'] ||
            $lease->unit->property->landlord_id != auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized tenant or lease'], 403);
        }

        $balance = $lease->unit->deposit_amount - $data['amount'];

        $invoice = Invoice::create([
            'tenant_id'    => $data['tenant_id'],
            'lease_id'     => $lease->id,
            'unit_id'      => $data['unit_id'],
            'amount'       => $data['amount'],
            'landlord_id'  => auth()->id(),
            'property_id'  => $lease->unit->property->id,
            'balance'      => $balance,
            'payment_type' => 'nyumba',
            'status'       => 'unpaid',
            'invoice_date' => now(),
            'reference'    => 'INV-' . strtoupper(Str::random(8)), // ✅ fixed
            'due_date'     => $data['due_date'],
        ]);

        Unit::where('id', $data['unit_id'])
            ->update(['is_occupied' => 1, 'tenant_id' => $data['tenant_id']]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'invoice' => $invoice]);
        }

        return redirect()->route('landlord.invoices.index')
                         ->with('success', 'Invoice created successfully.');
    }

    public function show($id)
    {
        $invoice = Invoice::with('tenant', 'lease', 'lease.unit.property')
            ->where('landlord_id', auth()->id())
            ->findOrFail($id);

        return view('landlord.invoices.show', compact('invoice'));
    }

    public function edit($id)
    {
        $landlordId = auth()->id();
        $invoice = Invoice::with('tenant', 'lease', 'lease.unit.property')
            ->where('landlord_id', $landlordId)
            ->findOrFail($id);

        $leases = Lease::with('tenant', 'unit.property')
            ->whereHas('unit.property', fn($q) => $q->where('landlord_id', $landlordId))
            ->get();

        return view('landlord.invoices.edit', compact('invoice', 'leases'));
    }

public function update(Request $request, $id)
{
    $invoice = Invoice::where('landlord_id', auth()->id())->findOrFail($id);

    $data = $request->validate([
        'amount' => ['required', 'numeric', 'min:0'],
        'due_date' => ['required', 'date', 'after_or_equal:today'],
    ]);

    // Recalculate balance based on deposit
    $balance = $invoice->unit && $invoice->unit->deposit_amount
        ? $invoice->unit->deposit_amount - $data['amount']
        : $invoice->balance;

    $invoice->update([
        'amount' => $data['amount'],
        'due_date' => $data['due_date'],
        'balance' => $balance,
    ]);

    return redirect()->route('landlord.invoices.index')
                     ->with('success', 'Invoice updated successfully.');
}


    public function destroy($id)
    {
        $invoice = Invoice::where('landlord_id', auth()->id())->findOrFail($id);
        $invoice->delete();

        return redirect()->route('landlord.invoices.index')
                         ->with('success', 'Invoice deleted successfully.');
    }

    public function print($invoiceId)
    {
        $invoice = Invoice::with('tenant', 'property.owner')->findOrFail($invoiceId);
        return view('landlord.invoices.print', compact('invoice'));
    }

    public function restore($id)
    {
        $invoice = Invoice::onlyTrashed()->findOrFail($id);
        $invoice->restore();

        return redirect()->back()->with('success', 'Invoice restored successfully.');
    }
}
