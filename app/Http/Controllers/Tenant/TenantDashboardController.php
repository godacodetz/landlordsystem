<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\Lease;
use App\Models\SupportTicket;
use Carbon\Carbon;

class TenantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:tenant']);
    }

    public function index()
    {
        if (!Gate::allows('isTenant')) {
            abort(403);
        }

        $user = auth()->user();

        // Units zote ambazo tenant ana leases
        $units = Unit::with(['property.landlord', 'leases' => function ($query) use ($user) {
                        $query->where('tenant_id', $user->id);
                    }])
                    ->whereHas('leases', function ($query) use ($user) {
                        $query->where('tenant_id', $user->id);
                    })
                    ->get();

        $now = Carbon::now();

        // Payments summary
        $payments = Payment::where('tenant_id', $user->id)->get();

        $totalPaid = $payments->where('status', 'paid')->sum('amount');

        // Jumla ya deposits zote kwa leases za tenant
        $totalDeposit = Lease::where('tenant_id', $user->id)->sum('deposit_amount');

        // Total due = deposit - paid
        $totalDue = max($totalDeposit - $totalPaid, 0);

        // Recent tickets
        $recentTickets = SupportTicket::where('user_id', $user->id)
                              ->latest()
                              ->take(5)
                              ->get();

        return view('tenant.dashboard', compact(
            'units',
            'payments',
            'totalPaid',
            'totalDue',
            'recentTickets',
            'now'
        ));
    }
}
