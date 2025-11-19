<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Lease;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:landlord']);
    }

    // List all expenses (including soft deleted)
    public function index()
    {
        $expenses = Expense::where('landlord_id', auth()->id())
            ->withTrashed()
            ->latest()
            ->paginate(10);

        $leases = Lease::where('landlord_id', auth()->id())->get();

        return view('landlord.expenses.index', compact('expenses', 'leases'));
    }

    // Store new expense
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'amount' => 'required|numeric|min:0',
            'lease_id' => 'nullable|exists:leases,id',
            'type' => 'required|in:nyumba,system',
            'status' => 'required|in:active,inactive',
        ]);

        $data['landlord_id'] = auth()->id();

        if (!empty($data['lease_id'])) {
            $lease = Lease::with(['unit','property'])->find($data['lease_id']);
            if ($lease) {
                $data['property_id'] = $lease->property_id ?? ($lease->unit->property_id ?? null);
            }
        }

        $expense = Expense::create($data);

        if ($request->ajax()) {
            return response()->json([
                'id' => $expense->id,
                'title' => $expense->title,
                'amount' => $expense->amount,
                'type' => $expense->type,
                'status' => $expense->status,
                'lease_id' => $expense->lease_id,
                'lease_name' => optional($expense->lease->tenant)->name
                                ? optional($expense->lease->tenant)->name . ' - ' . optional($expense->lease->property)->name
                                : 'N/A',
            ]);
        }

        return redirect()->route('landlord.expenses.index')->with('success','Expense added successfully.');
    }

    // Edit expense
   // Edit expense
public function edit(Request $request, $id)
{
    $expense = Expense::where('id', $id)
        ->where('landlord_id', auth()->id())
        ->firstOrFail();

    // kama ni AJAX request (kwa mfano wakati bonyeza Edit button kwenye modal)
    if ($request->ajax()) {
        return response()->json([
            'id' => $expense->id,
            'title' => $expense->title,
            'description' => $expense->description,
            'amount' => $expense->amount,
            'lease_id' => $expense->lease_id,
            'type' => $expense->type,
            'status' => $expense->status,
        ]);
    }

    // kama ni normal page visit
    $leases = Lease::where('landlord_id', auth()->id())->get();
    return view('landlord.expenses.edit', compact('expense', 'leases'));
}

    // Update expense
    public function update(Request $request, $id)
    {
        $expense = Expense::where('id', $id)
            ->where('landlord_id', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'amount' => 'required|numeric|min:0',
            'lease_id' => 'nullable|exists:leases,id',
            'type' => 'required|in:nyumba,system',
            'status' => 'required|in:active,inactive',
        ]);

        if (!empty($data['lease_id'])) {
            $lease = Lease::with(['unit','property'])->find($data['lease_id']);
            if ($lease) {
                $data['property_id'] = $lease->property_id ?? ($lease->unit->property_id ?? null);
            }
        }

        $expense->update($data);

        if ($request->ajax()) {
            return response()->json([
                'id' => $expense->id,
                'title' => $expense->title,
                'amount' => $expense->amount,
                'type' => $expense->type,
                'status' => $expense->status,
                'lease_id' => $expense->lease_id,
                'lease_name' => optional($expense->lease->tenant)->name
                                ? optional($expense->lease->tenant)->name . ' - ' . optional($expense->lease->property)->name
                                : 'N/A',
            ]);
        }

        return redirect()->route('landlord.expenses.index')->with('success','Expense updated successfully.');
    }

    // Soft delete expense
    public function destroy($id, Request $request)
    {
        $expense = Expense::where('id', $id)
            ->where('landlord_id', auth()->id())
            ->firstOrFail();

        $expense->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('landlord.expenses.index')->with('success', 'Expense deleted (soft delete).');
    }

    // Restore soft deleted expense
    public function restore($id)
    {
        $expense = Expense::onlyTrashed()
            ->where('id', $id)
            ->where('landlord_id', auth()->id())
            ->firstOrFail();

        $expense->restore();

        return redirect()->route('landlord.expenses.index')->with('success', 'Expense restored successfully.');
    }

    // Permanently delete expense
    public function forceDelete($id)
    {
        $expense = Expense::onlyTrashed()
            ->where('id', $id)
            ->where('landlord_id', auth()->id())
            ->firstOrFail();

        $expense->forceDelete();

        return redirect()->route('landlord.expenses.index')->with('success', 'Expense permanently deleted.');
    }
}
