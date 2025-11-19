<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lease;
use App\Models\Unit;
use App\Models\Payments;
use App\Models\Ticket;
use App\Models\Complaint;

class TenantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:tenant']);
    }

    public function index()
    {
        $tenant = Auth::user();
         
        $units = Unit::with('property.landlord', 'leases') // attach property, landlord, leases
                     ->where('tenant_id', $tenant->id)
                     ->get();

        // Leases za tenant huyu
        $leases = Lease::where('tenant_id', $tenant->id)
                       ->with(['unit.property.landlord'])
                       ->get();

        // Jumla za malipo
         $totalPaid = Payments::where('tenant_id', $tenant->id)->sum('amount');
       // $totalDue  = Lease::where('tenant_id', $tenant->id)->sum('rent') - $totalPaid;
         $totalDeposit = $units->sum('deposit_amount');

        // Total due = total deposit - total paid
        $totalDue = max($totalDeposit - $totalPaid, 0);

        // Upcoming payments (mara nyingi due_date ipo kwenye Lease au PaymentPlan)
        $upcomingPayments = Lease::where('tenant_id', $tenant->id)
                                ->with('unit.property.landlord')
                                ->whereDate('start_date', '>=', now())
                                ->get();

        // Units alizo nazo
        $units = Unit::where('tenant_id', $tenant->id)
                     ->with('property.landlord')
                     ->get();

        // Recent support tickets
        $recentTickets = Complaint::where('tenant_id', $tenant->id)
                               ->latest()
                               ->take(5)
                               ->get();

        return view('tenant.dashboard', compact(
            'leases',
            'totalPaid',
            'totalDue',
            'upcomingPayments',
            'units',
            'recentTickets'
        ));
    }

    public function leases()
{
    $tenant = Auth::user();

    // leases zote za tenant huyu
    $leases = Lease::where('tenant_id', $tenant->id)
                   ->with(['unit.property.landlord'])
                   ->get();

    return view('tenant.leases.index', compact('leases'));
}
 public function expired()
    {
        $leases = Lease::where('tenant_id', auth()->id())
                        ->where('end_date', '<', now())
                        ->get();

        return view('tenant.leases.expired', compact('leases'));
    }

}
