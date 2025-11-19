<?php
namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Lease;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // invoices za tenant kupitia lease
        $invoices = Invoice::with(['payments', 'lease.property'])
            ->whereHas('lease', function($q) use ($user) {
                $q->where('tenant_id', $user->id);
            })
            ->get();

        return view('tenant.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $user = auth()->user();
        $leases = Lease::where('tenant_id', $user->id)->get();

        return view('tenant.invoices.create', compact('leases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lease_id' => 'required|exists:leases,id',
            'amount'   => 'required|numeric|min:0',
            'due_date' => 'required|date',
        ]);

        // Pata lease ili tupate property_id
        $lease = Lease::findOrFail($request->lease_id);

        Invoice::create([
            'tenant_id'   => auth()->id(), 
            'lease_id'     => $lease->id,
            'property_id'  => $lease->property_id,   // 👈 sasa property_id inajazwa
            'landlord_id'  => $lease->landlord_id, 
            'amount'       => $request->amount,
            'balance'      => $request->amount,      // 👈 default balance = amount
            'reference'    => 'INV-' . strtoupper(uniqid()),
            'status'       => 'unpaid',
            'Payment_type'       => 'nyumba',
            'due_date'     => $request->due_date,
            'invoice_date' => now(),
        ]);

        return redirect()->route('tenant.invoices.index')
                         ->with('success', 'Invoice created successfully.');
    }
}
