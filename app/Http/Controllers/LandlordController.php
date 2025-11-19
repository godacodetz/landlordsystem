<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Payments;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Lease;
use App\Models\User; // hakikisha umeongeza hii
use Carbon\Carbon;

class LandlordController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:landlord']);
    }

    public function index()
    {
        if (!Gate::allows('isLandlord')) {
            abort(403);
        }

        $landlordId = auth()->id();

        // Mapato yote
        $totalRevenue = Payments::whereHas('lease.unit.property', function ($q) use ($landlordId) {
            $q->where('landlord_id', $landlordId);
        })->sum('amount');

        // Jumla ya Expenses
        $totalExpenses = Expense::whereHas('property', function ($q) use ($landlordId) {
            $q->where('landlord_id', $landlordId);
        })->sum('amount');

        // Profit / Loss
        $profitOrLoss = $totalRevenue - $totalExpenses;

        // This month revenue
        $thisMonthRevenue = Payments::whereHas('lease.unit.property', function ($q) use ($landlordId) {
            $q->where('landlord_id', $landlordId);
        })->whereMonth('created_at', Carbon::now()->month)->sum('amount');

        // Last month revenue
        $lastMonthRevenue = Payments::whereHas('lease.unit.property', function ($q) use ($landlordId) {
            $q->where('landlord_id', $landlordId);
        })->whereMonth('created_at', Carbon::now()->subMonth()->month)->sum('amount');

        // Revenue change %
        $revenueChange = $lastMonthRevenue > 0
            ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 2)
            : 0;

        // Tenants count (kama Tenant ina unit->property)
        $tenantsCount = Tenant::whereHas('unit.property', function ($q) use ($landlordId) {
            $q->where('landlord_id', $landlordId);
        })->count();

        // Properties with tenants (kwa table)
        $properties = Property::where('landlord_id', $landlordId)
            ->with('tenants')
            ->get();

        // ==== Top property contributor (profit) ====
        $propertyRevenue = Payments::selectRaw('units.property_id, SUM(payments.amount) as total')
            ->join('leases', 'payments.lease_id', '=', 'leases.id')
            ->join('units', 'leases.unit_id', '=', 'units.id')
            ->whereHas('lease.unit.property', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            })
            ->groupBy('units.property_id')
            ->pluck('total', 'units.property_id');

        $propertyExpense = Expense::selectRaw('property_id, SUM(amount) as total')
            ->whereHas('property', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            })
            ->groupBy('property_id')
            ->pluck('total', 'property_id');

        $propertyProfit = collect();
        foreach ($propertyRevenue as $propId => $rev) {
            $exp = $propertyExpense[$propId] ?? 0;
            $propertyProfit[$propId] = $rev - $exp;
        }

        $topPropertyId = $propertyProfit->sortDesc()->keys()->first();
        $topPropertyProfit = $propertyProfit[$topPropertyId] ?? 0;
        $totalProfit = $propertyProfit->sum();

        $percentageContribution = $totalProfit != 0
            ? round(($topPropertyProfit / $totalProfit) * 100, 2)
            : 0;

        $topPropertyName = $topPropertyId
            ? Property::where('id', $topPropertyId)->value('name')
            : null;

        // Leases za landlord
        $leases = Lease::whereHas('unit.property', function ($q) use ($landlordId) {
            $q->where('landlord_id', $landlordId);
        })->get();

        // ongeza key za miezi zilizobaki na zilizopita
        $leases->transform(function ($lease) {
            $endDate = Carbon::parse($lease->end_date);
            $startDate = Carbon::parse($lease->start_date);
            $now = Carbon::now();

            $lease->days_remaining = $now->diffInDays($endDate, false);
            $lease->months_remaining = $now->diffInMonths($endDate, false);
            $lease->days_passed = $startDate->diffInDays($now, false);
            $lease->months_passed = $startDate->diffInMonths($now, false);

            return $lease;
        });

        $notifications = collect();

        return view('landlord.dashboard', compact(
            'thisMonthRevenue',
            'lastMonthRevenue',
            'revenueChange',
            'totalRevenue',
            'totalExpenses',
            'profitOrLoss',
            'tenantsCount',
            'properties',
            'topPropertyName',
            'topPropertyProfit',
            'percentageContribution',
            'notifications',
            'leases'
        ));
    }

    public function edit($id)
    {
        $tenant = User::findOrFail($id);
        $properties = auth()->user()->properties;

        return view('landlord.tenants.edit', compact('tenant', 'properties'));
    }
}
