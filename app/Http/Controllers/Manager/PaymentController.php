<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Payments;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\User;
use App\Models\tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Lease; 
use App\Models\Unit;
use App\Models\Property;    

class PaymentController extends Controller
{
    // Main list
    public function index()
    {
        $payments = Payments::whereNull('deleted_at')->latest()->paginate(10);
        return view('manager.payments.index', compact('payments'));
    }

    // Complete payments
    public function complete()
    {
        $payments = Payments::whereNull('deleted_at')
                      ->where('status', 'paid')->latest()->paginate(10);
        return view('manager.payments.complete', compact('payments'));
    }

    // Incomplete payments
    public function incomplete()
    {
        $payments = Payments::whereNull('deleted_at')
                      ->where('status', 'incomplete')->latest()->paginate(10);
        return view('manager.payments.incomplete', compact('payments'));
    }

    // Expenses / Paid out
public function expenses()
{
    $manager = auth()->user(); // Manager aliye login

    // Tafuta landlords walio na code_id sawa na manager na role = landlord
    $landlordIds = \App\Models\User::where('role', 'landlord')
                    ->whereNull('deleted_at')
                    ->where('code_id', $manager->code_id)
                    ->pluck('id');

    // Chukua expenses za landlords hao
    $expenses = \App\Models\Expense::whereIn('landlord_id', $landlordIds)
                    ->whereNull('deleted_at')   
                    ->latest()
                    ->paginate(10);

    return view('manager.payments.expenses', compact('expenses'));
}


    // Edit form
    public function edit(Payments $payment)
    {
        return view('manager.payments.edit', compact('payment'));
    }

    // Update record
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        $payment->update($request->only('amount', 'status'));
        return redirect()->route('manager.payments.index')
                         ->with('success', 'Payment updated successfully.');
    }

    // Delete
    public function destroy(Payments $payment)
    {
        $payment->delete();
        return redirect()->route('manager.payments.index')
                         ->with('success', 'Payment deleted successfully.');
    }
    public function payments($tenantId)
    {
        $tenant = Tenant::findOrFail($tenantId);
        $payments = Payments::whereNull('deleted_at')
                         ->where('tenant_id', $tenant->user_id)->get();

        return view('manager.tenants.payments', compact('tenant', 'payments'));
    }

public function terminate($tenantId)
{
    $tenant = Tenant::findOrFail($tenantId);

    $units = $tenant->units ?? collect(); // Hakikisha $units ni collection hata kama null

    foreach ($units as $unit) {
        $unit->update([
            'tenant_id' => null,
            'is_occupied' => 0,
            'status' => 'dirty',
        ]);
    }

    $lease = $tenant->leases()->latest()->first();
    if ($lease) {
        $lease->update([
            'status' => 'terminated'
        ]);
    }

    return redirect()->route('manager.tenants.payments', $tenantId)
                     ->with('success', 'Lease terminated successfully.');
}


}
