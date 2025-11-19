<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Property;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'landlord') {
            $invoices = Invoice::whereHas('lease', function($q) use ($user) {
                $q->where('landlord_id', $user->id);
            })
            ->with(['lease.property', 'lease.tenant.user', 'payments'])
            ->latest()
            ->paginate(15);

            return view('landlord.invoices.index', compact('invoices'));
        }

        if ($user->role === 'tenant') {
            $invoices = Invoice::whereHas('lease', function($q) use ($user) {
                $q->where('tenant_id', $user->id);
            })
            ->with(['lease.property', 'payments'])
            ->latest()
            ->paginate(15);

            return view('tenant.invoices.index', compact('invoices'));
        }

        abort(403, "Unauthorized");
    }

    /**
     * Show create form (landlord only)
     */
    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'landlord') {
            abort(403);
        }

        $leases = Lease::where('landlord_id', $user->id)
            ->where('status', 'active')
            ->get();

        if ($leases->isEmpty()) {
            return redirect()->route('landlord.invoices.index')
                             ->with('error', 'Huna lease yoyote active. Tafadhali ongeza lease kwanza kabla ya kutengeneza invoice.');
        }

        return view('landlord.invoices.create', compact('leases'));
    }

    /**
     * Store invoice (landlord only)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'landlord') {
            abort(403);
        }

        $data = $request->validate([
            'lease_id'    => 'required|exists:leases,id',
            'amount'      => 'required|numeric|min:1',
            'invoice_date'=> 'required|date',
            'due_date'    => 'required|date|after_or_equal:invoice_date',
            'type'        => 'required|in:nyumba,system',
        ]);

        $lease = Lease::where('id', $request->lease_id)
                        ->where('landlord_id', $user->id) // ✔️ sahihi
                        ->firstOrFail();

        if ($lease->landlord_id !== $user->id) {
            abort(403);
        }

        Invoice::create([
            'lease_id'     => $data['lease_id'],
            'property_id'  => $lease->property_id, // 👈 tumerefer property_id ya lease
            'amount'       => $data['amount'],
            'balance'      => $data['amount'],
            'status'       => 'Unpaid',
            'type'         => $data['type'],
            'invoice_date' => $data['invoice_date'],
            'due_date'     => $data['due_date'],
            'reference'    => Str::upper(Str::random(10)),
        ]);

        return redirect()->route('landlord.invoices.index')
                         ->with('success', 'Invoice created successfully.');
    }

    /**
     * Show invoice
     */
    public function show(Invoice $invoice)
    {
        $user = Auth::user();

        if ($user->role === 'landlord' && $invoice->lease->landlord_id === $user->id) {
            return view('landlord.invoices.show', compact('invoice'));
        }

        if ($user->role === 'tenant' && $invoice->lease->tenant_id === $user->id) {
            return view('tenant.invoices.show', compact('invoice'));
        }

        abort(403);
    }

    /**
     * Edit (landlord only)
     */
    public function edit(Invoice $invoice)
    {
        $user = Auth::user();
        if ($user->role !== 'landlord' || $invoice->lease->landlord_id !== $user->id) {
            abort(403);
        }

        $leases = Lease::where('landlord_id', $user->id)
            ->where('status', 'active')
            ->get();

        return view('landlord.invoices.edit', compact('invoice', 'leases'));
    }

    /**
     * Update (landlord only)
     */
    public function update(Request $request, Invoice $invoice)
    {
        $user = Auth::user();
        if ($user->role !== 'landlord' || $invoice->lease->landlord_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'lease_id'    => 'required|exists:leases,id',
            'amount'      => 'required|numeric|min:1',
            'invoice_date'=> 'required|date',
            'due_date'    => 'required|date|after_or_equal:invoice_date',
            'status'      => 'required|in:active,inactive',
            'type'        => 'required|in:nyumba,system',
        ]);
        
        // Pata lease mpya
        $lease = Lease::findOrFail($data['lease_id']);
        $totalPaid = $invoice->payments()->sum('amount');

        $invoice->update([
            'lease_id'     => $data['lease_id'],
            'property_id'  => $lease->property_id, // 👈 ongeza hapa pia
            'amount'       => $data['amount'],
            'balance'      => max(0, $data['amount'] - $totalPaid),
            'status'       => $data['status'],
            'type'         => $data['type'],
            'invoice_date' => $data['invoice_date'],
            'due_date'     => $data['due_date'],
        ]);

        return redirect()->route('landlord.invoices.index')
                         ->with('success', 'Invoice updated successfully.');
    }

    /**
     * Delete (landlord only)
     */
    public function destroy(Invoice $invoice)
    {
        $user = Auth::user();
        if ($user->role !== 'landlord' || $invoice->lease->landlord_id !== $user->id) {
            abort(403);
        }

        $invoice->delete();

        return redirect()->route('landlord.invoices.index')
                         ->with('success', 'Invoice deleted successfully.');
    }
}
