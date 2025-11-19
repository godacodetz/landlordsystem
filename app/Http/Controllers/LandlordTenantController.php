<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LandlordTenantController extends Controller
{
    // Landlord ana block tenant
    public function block($id)
    {
        $tenant = User::findOrFail($id);
        if($tenant->role !== 'tenant') {
            return back()->with('error','Invalid action. Only tenants can be blocked.');
        }

        $tenant->status = 'blocked';
        $tenant->save();

        return back()->with('success','Tenant blocked successfully.');
    }

    // Landlord ana unblock tenant
    public function unblock($id)
    {
        $tenant = User::findOrFail($id);
        if($tenant->role !== 'tenant') {
            return back()->with('error','Invalid action. Only tenants can be unblocked.');
        }

        $tenant->status = 'active';
        $tenant->save();

        return back()->with('success','Tenant unblocked successfully.');
    }
}
