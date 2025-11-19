<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $cashierCode = auth()->user()->code_id;

        $tenantsQuery = Tenant::whereHas('landlord', function ($query) use ($cashierCode) {
            $query->where('code_id', $cashierCode);
        });

        $tenantsCount = $tenantsQuery->count();
        $tenantIds = $tenantsQuery->pluck('user_id');

        $invoicesBase = Invoice::whereIn('tenant_id', $tenantIds);
        $totalInvoices = (clone $invoicesBase)->count();

        $invoiceDetails = Invoice::with(['tenant.user', 'tenant.unit.property', 'payments'])
            ->whereIn('tenant_id', $tenantIds)
            ->get()
            ->map(function ($inv) {
                $paid = $inv->payments->sum('amount');
                return [
                    'tenant_name'   => optional($inv->tenant->user)->name,
                    'unit_name'     => optional($inv->tenant->unit)->unit_name,
                    'property_name' => optional(optional($inv->tenant->unit)->property)->name,
                    'amount_invoice'=> $inv->amount,
                    'amount_paid'   => $paid,
                ];
            });

        $totalPaid = $invoiceDetails->sum('amount_paid');
        $landlordIds = $tenantsQuery->pluck('landlord_id')->unique();
        $totalExpenses = Expense::whereIn('landlord_id', $landlordIds)->sum('amount');

        return view('cashier.reports.index', compact(
            'tenantsCount',
            'totalInvoices',
            'invoiceDetails',
            'totalPaid',
            'totalExpenses'
        ));
    }

    public function exportPdf()
    {
        $cashierCode = auth()->user()->code_id;

        $tenantsQuery = Tenant::whereHas('landlord', function ($query) use ($cashierCode) {
            $query->where('code_id', $cashierCode);
        });

        $tenantsCount = $tenantsQuery->count();
        $tenantIds = $tenantsQuery->pluck('user_id');
        $totalInvoices = Invoice::whereIn('tenant_id', $tenantIds)->count();

        $invoiceDetails = Invoice::with(['tenant.user', 'tenant.unit.property', 'payments'])
            ->whereIn('tenant_id', $tenantIds)
            ->get()
            ->map(function ($inv) {
                $paid = $inv->payments->sum('amount');
                return [
                    'tenant_name'   => optional($inv->tenant->user)->name,
                    'unit_name'     => optional($inv->tenant->unit)->unit_number,
                    'property_name' => optional(optional($inv->tenant->unit)->property)->name,
                    'amount_invoice'=> $inv->amount,
                    'amount_paid'   => $paid,
                ];
            });

        $totalPaid = $invoiceDetails->sum('amount_paid');
        $landlordIds = $tenantsQuery->pluck('landlord_id')->unique();
        $totalExpenses = Expense::whereIn('landlord_id', $landlordIds)->sum('amount');
            
        $landlord = User::whereIn('id', $landlordIds)->first();
        $landlordBusinessName = $landlord ? $landlord->busness_name : '';

        $html = View::make('cashier.reports.pdf', compact(
            'tenantsCount',
            'totalInvoices',
            'invoiceDetails',
            'totalPaid',
            'totalExpenses',
            'landlordBusinessName'
        ))->render();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream('Cashier_Report.pdf');
    }

  public function expensesPage()
{
    $user = auth()->user();

    // Pata landlord aliye chini ya cashier huyu
    $landlord = \App\Models\User::where('id', $user->landlord_id ?? 2)->first(); // fallback 2 kama test

    // Pata list ya properties za landlord huyo
    $properties = \App\Models\Property::where('landlord_id', $landlord->id ?? 2)->get();

    // Pata expenses
    $expenses = \App\Models\Expense::with('property')
        ->where('landlord_id', $landlord->id ?? 2)
        ->get();

    $totalExpenses = $expenses->sum('amount');

    // Pata landlord business name
    $landlordBusinessName = $landlord->busness_name ?? '';

    // Pata notifications
    $notifications = \App\Models\Notification::where('user_id', $user->id)
        ->latest()
        ->take(10)
        ->get();

    return view('cashier.reports.cashier_expenses', compact(
        'expenses',
        'totalExpenses',
        'landlordBusinessName',
        'notifications',
        'properties' // <-- hii ndiyo ilikuwa haipo
    ));
}


    public function expensesPdf()
    {
        $cashierCode = auth()->user()->code_id;

        $tenantsQuery = Tenant::whereHas('landlord', function ($query) use ($cashierCode) {
            $query->where('code_id', $cashierCode);
        });

        $tenantIds = $tenantsQuery->pluck('user_id');
        $landlordIds = $tenantsQuery->pluck('landlord_id')->unique();

        $invoiceDetails = Invoice::with(['tenant.user', 'tenant.unit.property', 'payments'])
            ->whereIn('tenant_id', $tenantIds)
            ->get()
            ->map(function ($inv) {
                $paid = $inv->payments->sum('amount');
                return [
                    'tenant_name'   => optional($inv->tenant->user)->name,
                    'unit_name'     => optional($inv->tenant->unit)->unit_name,
                    'property_name' => optional(optional($inv->tenant->unit)->property)->name,
                    'amount_invoice'=> $inv->amount,
                    'amount_paid'   => $paid,
                ];
            });

        $totalExpenses = Expense::whereIn('landlord_id', $landlordIds)->sum('amount');
        $expenses = Expense::with('property')->whereIn('landlord_id', $landlordIds)->get();

        $totalPaid = $invoiceDetails->sum('amount_paid');
        $landlordBusinessName = optional(auth()->user())->busness_name ?? 'Business Name';

        $pdf = Pdf::loadView('cashier.reports.cashier_expenses_pdf', compact(
            'invoiceDetails', 'totalExpenses', 'totalPaid', 'landlordBusinessName', 'expenses'
        ));

        return $pdf->stream('cashier_expenses_report.pdf');
    }

    // ✅ New Store Method (moved here)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'property_id' => 'nullable|integer'
        ]);

        $cashierCode = auth()->user()->code_id;
        $landlord = User::where('code_id', $cashierCode)->first();

        if (!$landlord) {
            return response()->json(['error' => 'Landlord not found for this cashier'], 404);
        }

        Expense::create([
            'landlord_id' => $landlord->id,
            'property_id' => $request->property_id,
            'title' => $request->title,
            'description' => $request->description,
            'amount' => $request->amount,
        ]);

        return redirect()->back()->with('success', 'Expense added successfully!');
    }
}
