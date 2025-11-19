<?php

namespace App\Http\Controllers\Cashier;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\Unit;

class InvoiceController extends Controller
{
     // hakikisha umeimport model yako ya Unit

public function index(Request $request)
{
    $cashier = Auth::user(); // cashier current user
    $landlordId = \App\Models\User::where('code_id', $cashier->code_id)
                    ->where('role', 'landlord')
                    ->pluck('id')
                    ->first();

    // Chukua tenants wa landlord huyu
    $tenants = Tenant::where('landlord_id', $landlordId)
                      ->whereNull('deleted_at')
                      ->whereHas('user', function($q) use ($cashier) {
                   $q->where('code_id', $cashier->code_id);
          })
           ->get();

    // invoices za tenants hao
    $invoices = Invoice::whereIn('tenant_id', $tenants->pluck('user_id'))
                        ->whereNull('deleted_at');

    // filters
    if ($request->tenant_id) {
        $invoices->where('tenant_id', $request->tenant_id);
    }
    if ($request->status) {
        $invoices->where('status', $request->status);
    }

    $invoices = $invoices->orderBy('due_date', 'desc')
                ->paginate($request->per_page ?? 15);

    // 🔹 Chukua payment methods dynamically kutoka payments table
    $enum = \DB::select("SHOW COLUMNS FROM payments WHERE Field = 'method'");
    preg_match("/'([^']+)'/", $enum[0]->Type, $matches);
    $paymentMethods = explode("','", $matches[1]);

    // 🔹 Chukua units za landlord huyu ili dropdown ya tenant iwork kwenye modal
    $units = Unit::with(['tenant','leases'])
            ->whereHas('property', function ($q) use ($landlordId) {
               $q->where('landlord_id', $landlordId);
            })
            ->get();

    return view('cashier.invoices.index', compact(
        'invoices', 
        'tenants', 
        'paymentMethods',
        'units' // ongeza hii
    ));
}

public function store(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'tenant_id'   => 'required|exists:tenants,id',
        'unit_id'     => 'required|integer|exists:units,id',
        'lease_id'    => 'required|integer|exists:leases,id',
        'amount'      => 'required|numeric|min:0',
        'due_date'    => 'required|date|after_or_equal:today',
        'payment_type'=> 'nullable|string',
        'status'      => 'required|string',
        'balance'     => 'nullable|numeric'
    ]);

    try {
        $tenant = \App\Models\Tenant::findOrFail($validated['tenant_id']);
        $unit   = \App\Models\Unit::findOrFail($validated['unit_id']);

        $invoice = new \App\Models\Invoice();
        $invoice->landlord_id   = $tenant->landlord_id;         // automatically from tenant
        $invoice->tenant_id     = $tenant->id;
        $invoice->property_id   = $unit->property_id;           // property of the unit
        $invoice->lease_id      = $validated['lease_id'];
        $invoice->invoice_date  = now();                        // current date
        $invoice->due_date      = Carbon::parse($validated['due_date']);
        $invoice->amount        = $validated['amount'];
        $invoice->balance       = $validated['balance'] ?? $validated['amount'];
        $invoice->status        = $validated['status'];
        $invoice->payment_type  = $validated['payment_type'] ?? 'nyumba';
        $invoice->reference     = 'INV-' . strtoupper(Str::random(8));

        $invoice->save();

        return redirect()->back()->with('success', 'Invoice created successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to create invoice: '.$e->getMessage());
    }
}



    public function show(Invoice $invoice)
    {
        return view('cashier.invoices.show', compact('invoice'));
    }

    public function tenantInvoices(Tenant $tenant)
    {
        $invoices = $tenant->invoices()->where('status', '!=', 'paid')->get();
        return response()->json($invoices);
    }

    public function export($format, Request $request)
    {
        $cashierCode = Auth::user()->code_id;

        // tenant ids ambao landlord wao code_id = cashierCode
        $tenantIds = Tenant::whereHas('landlord', function($q) use ($cashierCode) {
            $q->where('code_id', $cashierCode);
        })->pluck('user_id');

        $invoices = Invoice::whereIn('tenant_id', $tenantIds);

        // Apply optional filters
        if ($request->tenant_id) {
            $invoices->where('tenant_id', $request->tenant_id);
        }

        if ($request->status) {
            $invoices->where('status', $request->status);
        }

        $invoices = $invoices->get();
        $totalPaid = $invoices->where('status', 'paid')->sum('amount');
        $totalAll = $invoices->sum('amount');
        $totalUnpaid = $totalAll - $totalPaid;

        if ($format == 'pdf') {
             $pdf = Pdf::loadView('cashier.invoices.export_pdf', [
            'invoices' => $invoices,
            'totalPaid' => $totalPaid,
            'totalAll' => $totalAll,
            'totalUnpaid' => $totalUnpaid,
        ]);
            return $pdf->download('invoices.pdf');
        } elseif ($format == 'csv') {
            $filename = 'invoices.csv';
            $handle = fopen($filename, 'w');
            fputcsv($handle, ['Tenant', 'Invoice Ref', 'Amount', 'Status', 'Due Date']);

            foreach ($invoices as $invoice) {
                fputcsv($handle, [
                    $invoice->tenant->user->name ?? '',
                    $invoice->reference,
                    $invoice->amount,
                    $invoice->status,
                    $invoice->due_date
                ]);
            }

            fclose($handle);

            return response()->download($filename)->deleteFileAfterSend(true);
        }
    }
}
