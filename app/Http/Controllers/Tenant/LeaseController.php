<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lease;

class LeaseController extends Controller
{
    public function index()
    {
        $tenant = auth()->user();

        $leases = Lease::where('tenant_id', $tenant->id)
                        ->with('property')
                        ->latest()
                        ->get();

        return view('tenant.leases.index', compact('leases'));
    }
}
