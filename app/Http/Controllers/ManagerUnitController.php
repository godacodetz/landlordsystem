<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class ManagerUnitController extends Controller
{
    public function index()
    {
        // Pata code_id ya user aliye login (manager)
        $userCode = auth()->user()->code_id;

        // Leta units ambazo landlord wake ana code_id sawa na ya user huyu
        $units = Unit::with(['tenant.user', 'property.landlord', 'invoices'])
            ->whereHas('property.landlord', function ($query) use ($userCode) {
                $query->where('code_id', $userCode);
            })
            ->get();

        return view('manager.units.index', compact('units'));
    }

    public function requestPayment(Request $request, Unit $unit)
    {    

        $request->validate([
            'method' => 'required|in:cash,bank,mobile',
        ]);

        $tenant = $unit->tenant;
        $invoice = $unit->invoices()->latest()->first();

        if (!$invoice) {
            return back()->with('error', 'No invoice found for this unit!');
        }
        if ($invoice->status === 'paid') {
            return back()->with('error', 'This invoice has already been paid.');
        }

         $invoice->status = 'paid';
         $invoice->save();

         \App\Models\Payments::create([
        'unit_id'   => $unit->id,
        'tenant_id' => $tenant->id,
        'invoice_id'=> $invoice->id,
        'amount'    => $invoice->amount,
        'status'  =>'due',
        'method'    => $request->method,
        'paid_at'   => now(),
    ]);
        

        return back()->with('success', 'Payment request sent successfully!');
    }
}
