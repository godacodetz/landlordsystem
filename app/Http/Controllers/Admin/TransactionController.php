<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\User; // Hii ndio landlords

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::where('type', 'system');

        // Filter kwa landlord name
        if ($request->filled('landlord')) {
            $query->whereHas('landlord', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->landlord.'%');
            });
        }

        // Filter kwa month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month)
                  ->whereYear('created_at', now()->year);
        }

        $transactions = $query->latest()->paginate(15);

        // Pata landlords wote (waactive)
        $landlords = User::where('role','landlord')->get();

        return view('admin.transactions.index', compact('transactions','landlords'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'method' => 'required|string|max:50',
        ]);

        Expense::create([
            'landlord_id' => $request->landlord_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'method' => $request->method,
            'type' => 'system',
        ]);

        return response()->json(['message'=>'Transaction added successfully']);
    }

    public function update(Request $request, $id)
    {
        $transaction = Expense::findOrFail($id);

        $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'method' => 'required|string|max:50',
        ]);

        $transaction->update([
            'landlord_id' => $request->landlord_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'method' => $request->method,
        ]);

        return response()->json(['message'=>'Transaction updated successfully']);
    }

    public function destroy($id)
    {
        $transaction = Expense::findOrFail($id);
        $transaction->delete();

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction deleted successfully');
    }
}
