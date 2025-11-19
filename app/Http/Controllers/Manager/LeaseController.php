<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\user;
use App\Models\Property;
use App\Models\Unit;    
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;

class LeaseController extends Controller
{
    public function downloadContract(Lease $lease)
    {
        // Manager aliye login
        $manager = Auth::user();

        // Pata landlord mwenye code_id sawa na manager
        $owner = User::where('code_id', $manager->code_id)
                     ->where('id', '!=', $manager->id)
                     ->first();

        // Load relations za lease
        $lease->load(['tenant', 'unit.property']);

        // Andaa data za kupeleka view
        $data = [
            'lease'     => $lease,
            'tenant'    => $lease->tenant,
            'unit'      => $lease->unit,
            'property'  => $lease->unit->property,
            'owner'     => $owner,      // landlord (user mwenye code_id sawa)
            'manager'   => $manager,    // manager aliye login
        ];

        // Generate PDF
        $pdf = Pdf::loadView('manager.leases.contract_pdf', $data)
                  ->setPaper('A4');

        // Download file
        return $pdf->download('lease-contract-' . $lease->id . '.pdf');
    }
}