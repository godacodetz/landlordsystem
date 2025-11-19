<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Plan;

class TenantController extends Controller
{
    public function index()
    {
        $landlord = auth()->user();

        $tenants = Tenant::with(['user', 'property', 'unit', 'lease', 'payments'])
            ->where('landlord_id', $landlord->id)
            ->latest()
            ->paginate();

        // optional transformation for view
        $tenants->getCollection()->transform(function ($tenant) {
            $tenant->unit_number = $tenant->unit->unit_number ?? '-';
            $tenant->rent_amount = $tenant->unit->rent_amount ?? 0;
            $tenant->total_paid  = $tenant->payments->sum('amount');
            return $tenant;
        });
        $plans = Plan::all();
        $properties = Property::where('landlord_id', $landlord->id)->get();

        return view('landlord.tenants.index', compact('tenants', 'properties', 'plans'));
    }

    public function create()
    {
        $landlordId = auth()->id();

        $properties = Property::where('landlord_id', $landlordId)->get();

        $units = Unit::whereHas('property', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            })
            ->whereNull('tenant_id') // available units
            ->get();

        return view('landlord.tenants.create', compact('properties', 'units'));
    }

    public function store(Request $request)
    {
        $landlord = auth()->user();

        if (!$landlord->code_id || !$landlord->code_expires_at) {
            return redirect()->back()->with('error', 'You cannot register a tenant without System Activation Code.');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'nullable|string|max:20',
            'property_id' => 'required|exists:properties,id',
            'unit_id'     => 'required|exists:units,id',
        ]);

        // verify property belongs to landlord
        $property = Property::where('id', $request->property_id)
            ->where('landlord_id', $landlord->id)
            ->first();
        if (!$property) {
            return back()->with('error', 'Selected property not found or not owned by you.');
        }

        // verify unit belongs to property and is available
        $unit = Unit::where('id', $request->unit_id)
            ->where('property_id', $property->id)
            ->first();
        if (!$unit) {
            return back()->with('error', 'Selected unit not found under this property.');
        }
        if ($unit->tenant_id) {
            return back()->with('error', 'Selected unit is already occupied.');
        }

        DB::transaction(function () use ($request, $landlord, $unit) {
            // create user
            $user = User::create([
                'name'            => $request->name,
                'email'           => $request->email,
                'phone'           => $request->phone,
                'role'            => 'tenant',
                'code_id'         => $landlord->code_id,
                'code_expires_at' => $landlord->code_expires_at,
                'password'        => bcrypt('123456789'),
            ]);

            // create tenant record linking to user
            $tenant = Tenant::create([
                'user_id'     => $user->id,
                'landlord_id' => $landlord->id,
                'code_id'     => $landlord->code_id,
                'property_id' => $request->property_id,
                'unit_id'     => $request->unit_id,
            ]);

            // assign unit -> use user id (NOT tenant id)
            $unit->update([
                'tenant_id' => $user->id,
                'is_occupied' => 1,
            ]);
        });

        return redirect()->route('landlord.tenants.index')
            ->with('success', 'Tenant created successfully with default password 123456789.');
    }

    // CSV Export (unchanged)
    public function exportCsv()
    {
        $tenants = Tenant::with(['user','property','unit'])
            ->whereHas('property', fn($q)=> $q->where('landlord_id', auth()->id()))
            ->get();

        $filename = "tenants_" . date('Y-m-d_His') . ".csv";
        $handle = fopen('php://output', 'w');
        ob_start();

        fputcsv($handle, ['Name','Phone','Email','Property','Unit']);
        foreach($tenants as $tenant){
            fputcsv($handle, [
                $tenant->user->name ?? '',
                $tenant->user->phone ?? '',
                $tenant->user->email ?? '',
                $tenant->property->name ?? '',
                $tenant->unit->unit_number ?? ''
            ]);
        }

        $csv = ob_get_clean();
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    // CSV Import (ensure unit tenant_id set to user id)
   public function importCsv(Request $request)
{
    $request->validate(['file' => 'required|mimes:csv,txt']);
    $file = fopen($request->file('file')->getRealPath(), 'r');
    $header = fgetcsv($file); // skip header
    $count = 0;

    $landlord = auth()->user();

    DB::beginTransaction();
    try {
        while (($row = fgetcsv($file)) !== false) {
            [$name, $phone, $email, $propertyName, $unitNumber] = array_map('trim', $row);

            if (!$propertyName || !$unitNumber || !$email) {
                continue; // skip invalid rows
            }

            // 🔹 1. Hakikisha property ipo na inamilikiwa na landlord
            $property = Property::firstOrCreate(
                ['name' => $propertyName, 'landlord_id' => $landlord->id],
                [
                    'location'  => 'Unknown',
                    'owner_id'  => $landlord->id,
                    'max_units' => null,
                ]
            );

            // 🔹 2. Hakikisha unit ipo ndani ya property hiyo na haina mpangaji
            $unit = Unit::firstOrCreate(
                ['unit_number' => $unitNumber, 'property_id' => $property->id],
                ['is_occupied' => 0, 'rent_amount' => 0]
            );

            if ($unit->is_occupied == 1 || $unit->tenant_id != null) {
                throw new \Exception("Unit '{$unitNumber}' tayari ina mpangaji.");
            }

            // 🔹 3. Tengeneza user (tenant user) na mirathi code_id ya landlord
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'            => $name,
                    'phone'           => $phone,
                    'role'            => 'tenant',
                    'code_id'         => $landlord->code_id,
                    'code_expires_at' => $landlord->code_expires_at,
                    'password'        => Hash::make('123456789'),
                ]
            );

            // 🔹 4. Hakikisha tenant record ipo
            Tenant::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'landlord_id' => $landlord->id,
                    'code_id'     => $landlord->code_id,
                    'property_id' => $property->id,
                    'unit_id'     => $unit->id,
                ]
            );

            // 🔹 5. Weka unit ikae occupied na link user_id
            $unit->update([
                'is_occupied' => 1,
                'tenant_id'   => $user->id,
            ]);

            $count++;
        }

        DB::commit();
    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->with('error', 'Import failed: ' . $e->getMessage());
    }

    return back()->with('success', "Successfully imported {$count} tenants.");
}

    public function edit(Tenant $tenant)
    {
        $landlord = auth()->user();
        if ($tenant->landlord_id !== $landlord->id) abort(403);

        $properties = $landlord->properties;
        $units = Unit::where('property_id', $tenant->property_id)->get();

        return view('landlord.tenants.edit', compact('tenant', 'properties', 'units'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $landlord = auth()->user();
        if ($tenant->landlord_id !== $landlord->id) abort(403);

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => ['required','email', Rule::unique('users','email')->ignore($tenant->user_id)],
            'password'    => 'nullable|min:6',
            'phone'       => 'nullable|string|max:20',
            'property_id' => 'nullable|exists:properties,id',
            'unit_id'     => 'nullable|exists:units,id',
        ]);

        $newUnitId = $request->unit_id ?? null;
        // Pre-check new unit if provided
        if ($newUnitId) {
            $unit = Unit::where('id', $newUnitId)->first();
            if (!$unit) return back()->with('error', 'Selected unit not found.');
            if ($unit->property->landlord_id !== $landlord->id) {
                return back()->with('error', 'Selected unit does not belong to your properties.');
            }
            // If unit is occupied by someone else (different user)
            if ($unit->tenant_id && $unit->tenant_id != $tenant->user_id) {
                return back()->with('error', 'Selected unit is already occupied.');
            }
        }

        DB::transaction(function () use ($request, $tenant, $newUnitId) {
            // Update user
            $tenantUser = $tenant->user;
            $tenantUser->update([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => $request->password ? bcrypt($request->password) : $tenantUser->password,
            ]);

            // If tenant is moving units
            if ($newUnitId && $newUnitId != $tenant->unit_id) {
                // Vacate old unit (if any)
                if ($tenant->unit_id) {
                    Unit::where('id', $tenant->unit_id)->update([
                        'is_occupied' => 0,
                        'tenant_id' => null
                    ]);
                }

                // Assign new unit to this tenant (use user id)
                Unit::where('id', $newUnitId)->update([
                    'is_occupied' => 1,
                    'tenant_id' => $tenantUser->id
                ]);

                // Update tenant record
                $tenant->update([
                    'property_id' => $request->property_id ?? $tenant->property_id,
                    'unit_id' => $newUnitId,
                ]);
            } else {
                // No unit change, only update property if provided
                $tenant->update([
                    'property_id' => $request->property_id ?? $tenant->property_id,
                ]);
            }
        });

        return back()->with('success', 'Tenant updated successfully!');
    }

    public function destroy(Tenant $tenant)
    {
        $landlord = auth()->user();
        if ($tenant->landlord_id !== $landlord->id) abort(403);

        DB::transaction(function () use ($tenant) {
            // Make sure unit is freed BEFORE deleting the user (prevents FK cascade issues)
            if ($tenant->unit) {
                $tenant->unit->update([
                    'is_occupied' => 0,
                    'tenant_id' => null
                ]);
            }

            // Option A: delete user (this will not affect units because tenant_id was set to null)
            // If you prefer to keep user record, comment out the next line.
            $tenant->user->delete();

            // Soft delete tenant record (or delete as per your design)
            $tenant->delete();
        });

        return redirect()->route('landlord.tenants.index')->with('success', 'Tenant deleted successfully.');
    }

    public function show(Tenant $tenant)
    {
        $landlord = auth()->user();
        if ($tenant->landlord_id !== $landlord->id) abort(403);

        $tenant->load(['user','property','unit','lease','payments']);
        return view('landlord.tenants.show', compact('tenant'));
    }
}
