<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Models\Invoice;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // List payments
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'landlord') {
            $payments = Payments::with('invoice.lease.tenant', 'invoice.lease.unit.property', 'plan')
                ->where('landlord_id', $user->id)
                ->latest()
                ->get();

            $invoices = Invoice::with('lease.tenant', 'lease.unit.property')
                ->whereHas('lease.unit.property', fn($q) => $q->where('landlord_id', $user->id))
                ->get();

        } else {
            $payments = Payments::with('invoice.lease.tenant', 'plan')
                ->where('tenant_id', $user->id)
                ->latest()
                ->get();

            $invoices = Invoice::with('lease.property')
                ->whereHas('lease', fn($q) => $q->where('tenant_id', $user->id))
                ->get();
        }

        $plans = Plan::all();

        // Get ENUM methods dynamically
        $enum = DB::select("SHOW COLUMNS FROM payments WHERE Field = 'method'")[0]->Type;
        preg_match("/^enum\('(.*)'\)$/", $enum, $matches);
        $methods = explode("','", $matches[1]);

        return view('payments.index', compact('payments', 'invoices', 'plans', 'methods'));
    }

    // Store payment
    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'plan_id'    => 'nullable|exists:plans,id',
            'amount'     => 'required|numeric|min:0',
            'method'     => 'required|string',
            'paid_at'    => 'nullable|date'
        ]);

        $invoice = Invoice::with('lease.tenant', 'lease.unit.property')->findOrFail($data['invoice_id']);
        $balance = $invoice->balance ?? 0;

        if($data['amount'] > $balance) {
            return response()->json(['error' => 'Amount exceeds remaining balance!'], 422);
        }

        $plan = isset($data['plan_id']) ? Plan::find($data['plan_id']) : null;

        $payment = Payments::create([
            'landlord_id' => $invoice->lease->unit->property->landlord_id ?? auth()->id(),
            'tenant_id'   => $invoice->lease->tenant->id,
            'lease_id'    => $invoice->lease->id,
            'invoice_id'  => $invoice->id,
            'plan_id'     => $data['plan_id'] ?? null,
            'amount'      => $data['amount'],
            'method'      => $data['method'],
            'status'      => 'paid',
            'type'        => 'nyumba',
            'due_date'    => $invoice->lease->end_date,
            'paid_at'     => $data['paid_at'] ?? now(),
        ]);

        // Update invoice balance
        $invoice->update([
            'balance' => max(0, $balance - $data['amount']),
            'status' => max(0, $balance - $data['amount']) == 0 ? 'paid' : 'due'
        ]);

        return response()->json(['success' => 'Payment added successfully']);
    }

    // Edit payment
    public function edit(Payments $payment)
    {
        $payment->load('plan');
        $enum = DB::select("SHOW COLUMNS FROM payments WHERE Field = 'method'")[0]->Type;
        preg_match("/^enum\('(.*)'\)$/", $enum, $matches);
        $methods = explode("','", $matches[1]);

        return response()->json([
            'payment' => $payment,
            'methods' => $methods
        ]);
    }

    // Update payment
    public function update(Request $request, Payments $payment)
    {
        $data = $request->validate([
            'amount'  => 'required|numeric|min:0',
            'plan_id' => 'nullable|exists:plans,id',
            'method'  => 'required|string',
            'status'  => 'required|in:due,paid,cancelled',
            'paid_at' => 'nullable|date'
        ]);

        $payment->update($data);

        return response()->json(['success' => 'Payment updated successfully']);
    }
    public function show($id)
{
    $payment = Payments::with('invoice.lease.tenant')->findOrFail($id);

    $invoice = $payment->invoice;
    $payments = Payments::where('invoice_id', $invoice->id)->get();
    $totalPaid = $payments->sum('amount');

    return response()->json([
        'payment' => $payment,
        'invoice' => $invoice,
        'payments' => $payments,
        'total_paid' => $totalPaid,
    ]);
}

    // Delete payment
    public function destroy(Payments $payment)
    {
        $payment->delete();
        return response()->json(['success' => 'Payment deleted successfully']);
    }
}
