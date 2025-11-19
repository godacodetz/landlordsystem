<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Invoice;
use App\Models\Tenant;

class PaymentsController extends Controller
{
    public function index()
    {
        $managerCodeId = auth()->user()->code_id;

        // chukua payments zote za manager huyu
        $payments = Payments::whereHas('tenant', function ($q) use ($managerCodeId) {
                $q->where('code_id', $managerCodeId);
            })
            ->with(['invoice', 'tenant'])
            ->latest()
            ->paginate(20);

        return view('manager.payments.index', compact('payments'));
    }

    public function create()
    {
        $invoices = Invoice::all();
        $tenants  = Tenant::all();

        return view('manager.payments.create', compact('invoices', 'tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount'     => 'required|numeric|min:0',
            'tenant_id'  => 'required|exists:tenants,id',
        ]);

        Payments::create([
            'invoice_id' => $request->invoice_id,
            'tenant_id'  => $request->tenant_id,
            'amount'     => $request->amount,
            'paid_at'    => now(),
            'status'     => 'paid',
        ]);

        return redirect()->route('manager.payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payments $payment)
    {
        return view('manager.payments.show', compact('payment'));
    }

    public function edit(Payments $payment)
    {
        $invoices = Invoice::all();
        $tenants  = Tenant::all();

        return view('manager.payments.edit', compact('payment', 'invoices', 'tenants'));
    }

    public function update(Request $request, Payments $payment)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $payment->update([
            'amount' => $request->amount,
            'status' => $request->status,
        ]);

        return redirect()->route('manager.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payments $payment)
    {
        $payment->delete();

        return redirect()->route('manager.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
