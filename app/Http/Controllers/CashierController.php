<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class CashierController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // cashier aliye login

        // code_id ya cashier
        $code = $user->code_id;

        // Payments za tenants wanaohusiana na landlord mwenye code_id hii
        $payments = Payments::whereHas('tenant', function ($query) use ($code) {
            $query->where('code_id', $code) // code_id ya landlord
            ->whereNull('deleted_at'); 
        })->latest()->take(5)->get();

        // Invoices count
        $invoicesCount = Invoice::whereHas('tenant', function ($query) use ($code) {
            $query->where('code_id', $code)
            ->whereNull('deleted_at');
        })->count();

        // Total Payments
        $totalPayments = Payments::whereHas('tenant', function ($query) use ($code) {
            $query->where('code_id', $code)
            ->whereNull('deleted_at');
        })->sum('amount');

        return view('cashier.dashboard', compact('payments', 'invoicesCount', 'totalPayments'));
    }
}