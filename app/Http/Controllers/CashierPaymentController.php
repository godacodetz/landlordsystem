<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Payments;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:cashier']);
    }

    /**
     * Display list of all payments
     */
    public function index()
    {
        $user = Auth::user();

        // ✅ Pata tenants walio chini ya cashier huyu na wenye lease hai
        $tenants = Tenant::whereHas('user', function($q) use ($user) {
                $q->where('code_id', $user->code_id);
            })
            ->whereHas('leases', function($q) {
                $q->whereNull('deleted_at');
            })
            ->with(['user', 'leases.property'])
            ->get();

        $tenantIds = $tenants->pluck('user_id');

        // ✅ Payments zote za tenants hawa
        $payments = Payments::whereIn('tenant_id', $tenantIds)
            ->with(['invoice.lease.tenant'])
            ->orderBy('paid_at', 'desc')
            ->paginate(10);

        // ✅ Invoices zinazohusiana nao
        $invoices = Invoice::whereIn('tenant_id', $tenantIds)->get();

        $methods = ['cash', 'mpesa', 'bank', 'cheque'];

        return view('cashier.payments.index', compact('payments', 'tenants', 'invoices', 'methods'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $user = Auth::user();

        $tenants = Tenant::whereHas('user', function($q) use ($user) {
                $q->where('code_id', $user->code_id);
            })
            ->whereHas('leases', function($q) {
                $q->whereNull('deleted_at');
            })
            ->with(['user', 'leases.property'])
            ->get();

        // ✅ Get enum payment methods dynamically
        $enum = DB::select("SHOW COLUMNS FROM payments WHERE Field = 'method'");
        preg_match("/enum\((.*)\)/", $enum[0]->Type, $matches);
        $methods = array_map(fn($m) => trim($m, "'"), explode(',', $matches[1]));

        return view('cashier.payments.create', compact('tenants', 'methods'));
    }

    /**
     * Fetch invoices dynamically for selected tenant (AJAX)
     */
    public function tenantInvoices($tenantId)
    {
        // ✅ pata tenant kwa user_id
        $tenant = Tenant::where('user_id', $tenantId)->firstOrFail();

        // ✅ invoices ambazo hazijalipwa kamili
        $invoices = $tenant->invoices()
            ->where('status', '!=', 'paid')
            ->with('lease.unit')
            ->get();

        return response()->json($invoices);
    }

    /**
     * Store new payment
     */
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,user_id',
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:1',
            'method' => 'required|string'
        ]);

        $tenant = Tenant::where('user_id', $request->tenant_id)->firstOrFail();
        $invoice = Invoice::findOrFail($request->invoice_id);

        // ✅ Check kama amount inazidi invoice
        if ($request->amount > $invoice->amount) {
            return back()->withErrors(['amount' => 'Amount cannot exceed invoice total.'])->withInput();
        }

        // ✅ Tambua lease active (firstOr null)
        $lease = $tenant->leases()->latest()->first();

        Payments::create([
            'landlord_id' => $lease?->property?->landlord_id,
            'tenant_id'   => $tenant->user_id,
            'lease_id'    => $lease?->id,
            'invoice_id'  => $invoice->id,
            'plan_id'     => $invoice->plan_id ?? null,
            'amount'      => $request->amount,
            'type'        => 'nyumba',
            'method'      => $request->method,
            'txn_ref'     => 'TXN-' . strtoupper(uniqid()),
            'paid_at'     => now(),
            'status'      => 'paid',
            'due_date'    => $invoice->due_date,
        ]);

        // ✅ Update invoice kama imelipwa kamili
        if ($request->amount >= $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->route('cashier.payments.index')->with('success', 'Payment added successfully.');
    }

    /**
     * Export payments to CSV or PDF
     */
    public function export($format)
    {
        $user = Auth::user();

        $tenants = Tenant::whereHas('user', function($q) use ($user) {
                $q->where('code_id', $user->code_id);
            })
            ->whereHas('leases', function($q) {
                $q->whereNull('deleted_at');
            })
            ->get();

        $tenantIds = $tenants->pluck('user_id');

        $payments = Payments::whereIn('tenant_id', $tenantIds)
            ->with(['invoice.lease.tenant.user'])
            ->orderBy('paid_at', 'desc')
            ->get();

        if ($format === 'csv') {
            $filename = 'payments_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=$filename"
            ];

            $callback = function() use ($payments) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Invoice', 'Tenant', 'Amount', 'Method', 'Paid Date', 'Status']);
                foreach ($payments as $p) {
                    fputcsv($file, [
                        $p->invoice->reference ?? '-',
                        $p->invoice->lease->tenant->user->name ?? '-',
                        number_format($p->amount, 0),
                        ucfirst($p->method),
                        $p->paid_at?->format('d-m-Y H:i') ?? '-',
                        ucfirst($p->status)
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        if ($format === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('cashier.payments.export_pdf', compact('payments'))
                ->setPaper('A4', 'portrait');
            return $pdf->download('payments_' . now()->format('Ymd_His') . '.pdf');
        }

        abort(404);
    }
}
