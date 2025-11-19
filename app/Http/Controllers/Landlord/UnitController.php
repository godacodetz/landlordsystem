<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\Property;
use Illuminate\Support\Facades\DB;

class UnitController extends Controller
{
    // Index: show all units, including soft deleted
   public function index(Request $request)
{
    $q = trim($request->get('q', ''));
    $perPage = $request->get('per_page', 50);

    $units = Unit::with(['property', 'tenant'])
        ->whereHas('property', fn($query) => $query->where('landlord_id', auth()->id()))
        ->whereNull('deleted_at') // 👈 exclude soft deleted units
        ->when($q, fn($query) => $query->where(function ($sub) use ($q) {
            $sub->where('unit_number', 'like', "%{$q}%")
                ->orWhereHas('property', fn($p) =>
                    $p->where('name', 'like', "%{$q}%")
                      ->orWhere('location', 'like', "%{$q}%")
                );
        }))
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    $properties = Property::where('landlord_id', auth()->id())->get();

    return view('landlord.units.index', compact('units', 'q', 'perPage', 'properties'));
}


    // Show form to create new unit
    public function create()
    {
        $properties = Property::where('landlord_id', auth()->id())->get();
        return view('landlord.units.create', compact('properties'));
    }

    // Store new unit
    public function store(Request $request)
    {
        $data = $request->validate([
            'property_id'    => 'required|exists:properties,id',
            'unit_number'    => 'required|string|max:50',
            'rent_amount'    => 'required|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'is_occupied'    => 'required|boolean',
            'status'         => 'nullable|string|max:50',
        ]);

        $property = Property::where('landlord_id', auth()->id())->findOrFail($data['property_id']);

        $existingUnitsCount = Unit::where('property_id', $property->id)->count();
        if (!is_null($property->max_units) && $existingUnitsCount >= $property->max_units) {
            return back()->withInput()->with('error', 'Umefikia kiwango cha juu cha units kwa property hii.');
        }

        $data['tenant_id'] = null;

        Unit::create($data);

        return redirect()->route('landlord.units.index')->with('success', 'Unit created successfully.');
    }

    // Edit unit
    public function edit(Unit $unit)
    {
        $this->authorizeUnit($unit);
        $properties = Property::where('landlord_id', auth()->id())->get();
        return view('landlord.units.edit', compact('unit', 'properties'));
    }

    // Update unit
    public function update(Request $request, Unit $unit)
    {
        $this->authorizeUnit($unit);

        $data = $request->validate([
            'property_id'    => 'required|exists:properties,id',
            'unit_number'    => 'required|string|max:50',
            'rent_amount'    => 'required|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'is_occupied'    => 'required|boolean',
            'status'         => 'nullable|string|max:50',
        ]);

        $unit->update($data);

        return redirect()->route('landlord.units.index')->with('success', 'Unit updated successfully.');
    }

    // Soft delete
    // Soft delete
   public function destroy(Unit $unit)
   {
       $this->authorizeUnit($unit);

       // 🛑 Kuzuia kufuta unit yenye mpangaji
     if ($unit->is_occupied == 1) {
           return redirect()->route('landlord.units.index')
            ->with('error', "You can not delete unit '{$unit->unit_number}' because it is still occupied.");
    }

       $unit->delete();
       return redirect()->route('landlord.units.index')->with('success', 'Unit deleted successfully.');
     }


    // Restore soft deleted unit
    public function restore($id)
    {
        $unit = Unit::withTrashed()->findOrFail($id);
        $this->authorizeUnit($unit);

        $unit->restore();
        return redirect()->route('landlord.units.index')->with('success', 'Unit restored successfully.');
    }

    // Permanently delete
    // Permanently delete
public function forceDelete($id)
{
    $unit = Unit::withTrashed()->findOrFail($id);
    $this->authorizeUnit($unit);

    // 🛑 Kuzuia kufuta kabisa unit yenye mpangaji
    if ($unit->is_occupied == 1) {
        return redirect()->route('landlord.units.index')
            ->with('error', "Huwezi kufuta kabisa unit '{$unit->unit_number}' kwa sababu bado ina mpangaji.");
    }

    $unit->forceDelete();
    return redirect()->route('landlord.units.index')->with('success', 'Unit permanently deleted.');
}
    // Fetch available units by property (AJAX)
    public function getUnitsByProperty(Request $request)
    {
        $propertyId = $request->get('property_id');
        if (!$propertyId) return response()->json([]);

        $units = Unit::where('property_id', $propertyId)
            ->whereNull('tenant_id')
            ->get(['id', 'unit_number', 'rent_amount']);

        return response()->json(['units' => $units]);
    }

public function importCsv(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt|max:2048',
    ]);

    $file = $request->file('file');
    $rows = array_map('str_getcsv', file($file->getRealPath()));

    // Remove header
    $header = array_map('trim', array_shift($rows));

    $requiredColumns = ['unit_number', 'property_name', 'rent_amount', 'deposit_amount', 'status'];

    // Check required columns
    foreach ($requiredColumns as $column) {
        if (!in_array($column, $header)) {
            return back()->with('error', "Missing required column: '{$column}'");
        }
    }

    $inserted = 0;
    $skipped = 0;
    $errors = [];

    DB::beginTransaction();
    try {
        foreach ($rows as $index => $row) {
            $row = array_map('trim', $row);
            $data = @array_combine($header, $row);

            // Validate required fields
            if (
                empty($data['unit_number']) ||
                empty($data['property_name']) ||
                !is_numeric($data['rent_amount']) ||
                !is_numeric($data['deposit_amount'])
            ) {
                $errors[] = [
                    'row' => $index + 2,
                    'message' => "Invalid or missing data."
                ];
                continue;
            }

            // Check if property exists by name
            $property = Property::where('name', $data['property_name'])
                ->where('landlord_id', auth()->id())
                ->first();

            if (!$property) {
                $errors[] = [
                    'row' => $index + 2,
                    'message' => "Property '{$data['property_name']}' This property does not exist."
                ];
                continue;
            }

            // Check duplicate
            $existing = Unit::where('property_id', $property->id)
                ->where('unit_number', $data['unit_number'])
                ->first();

            if ($existing) {
                $skipped++;
                $errors[] = [
                    'row' => $index + 2,
                    'message' => "Unit '{$data['unit_number']}' already exists."
                ];
                continue;
            }

            // Insert new unit
            Unit::create([
                'property_id'    => $property->id,
                'unit_number'    => $data['unit_number'],
                'rent_amount'    => $data['rent_amount'],
                'deposit_amount' => $data['deposit_amount'],
                'is_occupied'    => 0,
                'tenant_id'      => null,
                'status'         => $data['status'] ?? 'active',
            ]);

            $inserted++;
        }

        DB::commit();

        $msg = "{$inserted} units imported successfully.";
        if ($skipped > 0) $msg .= " {$skipped} duplicates skipped.";
        if (count($errors) > 0) $msg .= " " . count($errors) . " rows had issues.";

        return back()->with('success', $msg)->with('import_errors', $errors);

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error importing CSV: ' . $e->getMessage());
    }
}

    // Export CSV
    public function exportCsv()
    {
        $units = Unit::with('property')->whereHas('property', fn($q) => $q->where('landlord_id', auth()->id()))->get();

        $filename = "units.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($units) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Unit Number','Property','Rent Amount','Occupied','Status']);

            foreach ($units as $unit) {
                fputcsv($file, [
                    $unit->unit_number,
                    $unit->property->name ?? '-',
                    $unit->rent_amount,
                    $unit->is_occupied ? 1 : 0,
                    $unit->status ?? 'active',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Authorize unit belongs to landlord
    private function authorizeUnit(Unit $unit)
    {
        if ($unit->property->landlord_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
