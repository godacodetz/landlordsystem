<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Payments;
use App\Models\Lease;
use Barryvdh\DomPDF\Facade\Pdf;

class ManagerTenantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:manager']);
    }

    public function index(Request $request)
    {
        $manager = auth()->user();

        // Tafuta landlord mwenye code_id sawa na manager
        $landlord = User::where('code_id', $manager->code_id)
                        ->where('role', 'landlord')
                        ->first();

        if (!$landlord) {
            return redirect()->back()->with('error', 'No landlord assigned to you.');
        }

        // Pata tenants wanaokaa kwenye units za landlord huyu
        $query = Unit::with(['tenant.user', 'property'])
            ->whereHas('property', function ($q) use ($landlord) {
                $q->where('landlord_id', $landlord->id);
            })
            ->whereNull('deleted_at')
            ->whereNotNull('tenant_id'); // Only units with tenant
            
                        
        // Search kwa jina/email/phone ya tenant
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('tenant.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $units = $query->paginate($perPage);

        return view('manager.tenants.index', compact('units'));
    }

    public function show(Tenant $tenant)
    {
        $manager = auth()->user();

        // hakikisha tenant huyu anashare code_id na manager
        if ($tenant->user->code_id !== $manager->code_id) {
            abort(403, 'Unauthorized');
        }

        $tenant->load(['user','unit.property']);
        return view('manager.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        $manager = auth()->user();
        if ($tenant->user->code_id !== $manager->code_id) {
            abort(403, 'Unauthorized');
        }

        $tenant->load('user');
        return view('manager.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $manager = auth()->user();
        if ($tenant->user->code_id !== $manager->code_id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name'=>'required',
            'phone'=>'required'
        ]);

        // update user info
        $tenant->user->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'email'=>$request->email
        ]);

        return redirect()->route('manager.tenants.show',$tenant->id)
                         ->with('success','Tenant updated');
    }

    public function payments(Tenant $tenant)
    {
        $manager = auth()->user();
        if ($tenant->user->code_id !== $manager->code_id) {
            abort(403, 'Unauthorized');
        }

        // chukua payments za tenant huyu
        $payments = Payments::where('tenant_id', $tenant->user_id)->latest()->get();
        return view('manager.tenants.payments', compact('tenant','payments'));
    }

    public function terminate(Tenant $tenant)
    {
        $manager = auth()->user();
        if ($tenant->user->code_id !== $manager->code_id) {
            abort(403, 'Unauthorized');
        }

        // ondoa tenant kwenye unit
        $unit = $tenant->unit;
        if ($unit) {
            $unit->update(['tenant_id'=>null]);
        }

        // optionally deactivate tenant
        $tenant->delete();

        return back()->with('success','Lease terminated');
    }
public function create()
{
    $manager = auth()->user();

    $landlord = User::where('code_id', $manager->code_id)
                    ->where('role', 'landlord')
                    ->firstOrFail();

    // Pata properties za landlord huyu
    $properties = $landlord->properties()->get();

    return view('manager.tenants.create', compact('properties'));
}


public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'email'       => 'required|email|unique:users,email',
        'phone'       => 'required|string|max:20',
        'property_id' => 'required|exists:properties,id',
        'unit_id'     => 'required|exists:units,id',
    ]);

    // create user
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'password' => bcrypt('123456'), 
        'role'     => 'tenant',
        'code_id'  => auth()->user()->code_id,
    ]);

    // create tenant
    $tenant = Tenant::create([
        'user_id'     => $user->id,
        'property_id' => $request->property_id,
        'landlord_id' => $landlord->id,
        'unit_id'     => $request->unit_id,
        'status'      => 'active',
    ]);

    // assign tenant to unit
    Unit::where('id', $request->unit_id)->update(['tenant_id' => $tenant->id]);

    return redirect()->route('manager.tenants.index')
                     ->with('success', 'Tenant added successfully and assigned to unit.');
}
public function propertyUnits(Request $request)
{
    $manager = auth()->user();

    $landlord = User::where('code_id', $manager->code_id)
                    ->where('role', 'landlord')
                    ->firstOrFail();

    $units = Unit::where('property_id', $request->property_id)
                 ->whereNull('tenant_id')
                 ->whereHas('property', function ($q) use ($landlord) {
                     $q->where('landlord_id', $landlord->id);
                 })
                 ->get(['id','unit_number']);

    return response()->json(['units' => $units]);
}


public function inactive()
{
    $manager = auth()->user();
    $landlord = User::where('code_id', $manager->code_id)
                    ->where('role', 'landlord')
                    ->firstOrFail();

    $tenants = Tenant::with(['user','unit'])
        ->where('status','inactive')
        ->whereNull('deleted_at')
        ->whereHas('unit.property', function ($q) use ($landlord) {
            $q->where('landlord_id', $landlord->id);
        })
        ->paginate(10);

    return view('manager.tenants.inactive', compact('tenants'));
}


   
public function units()
{
    $manager = auth()->user();

    $landlord = User::where('code_id', $manager->code_id)
                    ->where('role', 'landlord')
                    ->firstOrFail();

    $units = Unit::with(['tenant.user','property'])
        ->whereHas('property', function ($q) use ($landlord) {
            $q->where('landlord_id', $landlord->id);
        })
        ->whereNull('deleted_at')
        ->paginate(10);

    return view('manager.tenants.units', compact('units'));
}


}
