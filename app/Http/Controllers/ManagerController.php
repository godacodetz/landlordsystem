<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Tenant;
use App\Models\Lease;
use App\Models\Payments;
use App\Models\Expense;
use App\Models\MaintenanceReport;
use App\Models\Messages;
use App\Models\Notification;
 use Carbon\Carbon;

class ManagerController extends Controller
{
   

public function dashboard()
{
    $manager = auth()->user();

    $landlordIds = User::where('code_id', $manager->code_id)
                        ->where('role', 'landlord')
                        ->pluck('id');

    $properties = Property::whereIn('owner_id', $landlordIds)->get();
    $unitIds = Unit::whereIn('property_id', $properties->pluck('id'))->pluck('id');
    $tenants = Tenant::whereIn('property_id', $properties->pluck('id'))->get();

    $propertiesCount = $properties->count();
    $tenantsCount = $tenants->count();
    $leasesCount = Lease::whereIn('unit_id', $unitIds)->count();

    $payments = Payments::whereIn('landlord_id', $landlordIds)
                        ->where('type', 'nyumba')
                        ->whereIn('tenant_id', $tenants->pluck('user_id'))
                        ->sum('amount');
    $expenses = Expense::whereIn('landlord_id', $landlordIds)->sum('amount');
    $totalProfit = $payments - $expenses;

    $maintenanceRequests = MaintenanceReport::whereIn('unit_id', $unitIds)
                                            ->where('status', 'pending')
                                            ->count();

    $messages = Messages::whereIn('receiver_id', $landlordIds)->count();
    $allUnitIds = Unit::whereIn('property_id', $properties->pluck('id'))->pluck('id');
    $vacantUnitsCount = Unit::whereIn('id', $allUnitIds)->whereNull('tenant_id')->count();
    $maxUnits = $allUnitIds->count();

    $propertiesSummary = $properties->map(function($property) use ($landlordIds, $tenants) {
        $units = Unit::where('property_id', $property->id)->pluck('id');
        $emptyUnits = Unit::whereIn('id', $units)->whereNull('tenant_id')->count();
        $occupiedUnits = Unit::whereIn('id', $units)->whereNotNull('tenant_id')->count();
        $totalUnits = $emptyUnits + $occupiedUnits;

        $tenantUserIds = $tenants->whereIn('property_id', [$property->id])->pluck('user_id');

        $propertyPayments = Payments::whereIn('landlord_id', $landlordIds)
                                    ->where('type', 'nyumba')
                                    ->whereIn('tenant_id', $tenantUserIds)
                                    ->sum('amount');

        $propertyExpenses = Expense::whereIn('landlord_id', $landlordIds)
                                   ->where('property_id', $property->id)
                                   ->sum('amount');

        return [
            'name' => $property->name,
            'empty_units' => $emptyUnits,
            'occupied_units' => $occupiedUnits,
            'total_units' => $totalUnits,
            'payments' => $propertyPayments,
            'expenses' => $propertyExpenses,
            'profit' => $propertyPayments - $propertyExpenses,
        ];
    });

    // **Hapa tunapata leases zinazokaribia kuisha (siku 30)**
    $leasesExpiring = Lease::whereIn('unit_id', $unitIds)
                ->whereBetween('end_date', [now(), now()->addDays(30)])
                ->with(['tenant', 'property', 'unit']) // toa `.user`
                ->get();

    $notifications = Notification::where('user_id', $manager->id)
                                 ->orderBy('created_at', 'desc')
                                 ->limit(10)
                                 ->get();

    return view('manager.dashboard', compact(
        'propertiesCount',
        'tenantsCount',
        'leasesCount',
        'payments',
        'expenses',
        'maintenanceRequests',
        'messages',
        'totalProfit',
        'propertiesSummary',
        'vacantUnitsCount',
        'maxUnits',
        'notifications',
        'leasesExpiring' // tunapitisha hizi leases kwenye view
    ));
}

}
