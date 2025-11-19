<?php

// app/Http/Controllers/LeaseController.php
namespace App\Http\Controllers;

use App\Models\user;
use App\Models\Lease;
use App\Models\tenant;
use App\Models\unit;
use App\Models\proprerty;

class LeaseViewController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:manager']);
    }

    public function show(Lease $lease)
    {
        // load relationships to avoid N+1
         $lease->load(['unit.tenant.user']);

        return view('manager.leases.show', compact('lease'));
    }
}
