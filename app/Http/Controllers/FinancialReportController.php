<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Models\Expense;
use App\Models\Transaction;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $landlord   = auth()->user();
        $landlordId = Auth::id();

        $property_id = $request->property_id ?? null;
        $location    = $request->location ?? null;
        $month       = $request->month ?? date('m');
        $year        = $request->year ?? date('Y');

        // Leta properties za landlord huyu pekee
        $properties = Property::where('landlord_id', $landlordId)->get();

        // TOTAL INCOME (Payments type='nyumba')
        $incomeQuery = Payments::where('type', 'nyumba')
            ->whereYear('paid_at', $year)
            ->whereMonth('paid_at', $month)
            ->whereHas('lease.unit.property', function($q) use ($landlordId){
                $q->where('landlord_id', $landlordId);
            });

        if ($property_id) {
            $incomeQuery->whereHas('lease.unit.property', function($q) use ($property_id){
                $q->where('property_id', $property_id);
            });
        }

        $income = $incomeQuery->sum('amount');

        // TOTAL EXPENSES
        $expenseQuery = Expense::query();

        // filter kwa property na landlord
        $expenseQuery->whereHas('lease.unit.property', function($q) use ($landlordId){
            $q->where('landlord_id', $landlordId);
        });

        if ($property_id) {
            $expenseQuery->whereHas('lease.unit', function($q) use ($property_id){
                $q->where('property_id', $property_id);
            });
        }

        if ($location) {
            $expenseQuery->whereHas('lease.unit.property', function($q) use ($location){
                $q->where('location', 'like', "%$location%");
            });
        }

        $totalExpenses = $expenseQuery->sum('amount');

        // system payments
        $systemPaymentsQuery = Payments::where('type', 'system')
            ->whereYear('paid_at', $year)
            ->whereMonth('paid_at', $month)
            ->whereHas('lease.unit.property', function($q) use ($landlordId){
                $q->where('landlord_id', $landlordId);
            });

        if ($property_id) {
            $systemPaymentsQuery->whereHas('lease.unit', function($q) use ($property_id){
                $q->where('property_id', $property_id);
            });
        }

        $systemPayments = $systemPaymentsQuery->sum('amount');

        $expense = $totalExpenses + $systemPayments;

        // PROFIT
        $profit = $income - $expense;

        // TRANSACTIONS (combine payments & expenses)
        $transactions = collect();

        // Payments type='nyumba' na type='system'
        $paymentTransactions = Payments::with(['lease.unit.property', 'lease.tenant'])
            ->whereYear('paid_at', $year)
            ->whereMonth('paid_at', $month)
            ->whereHas('lease.unit.property', function($q) use ($landlordId){
                $q->where('landlord_id', $landlordId);
            });

        if ($property_id) {
            $paymentTransactions->whereHas('lease.unit', function($q) use ($property_id){
                $q->where('property_id', $property_id);
            });
        }

        $transactions = $transactions->merge($paymentTransactions->get());

        // Expenses
        $expenseTransactions = Expense::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereHas('lease.unit.property', function($q) use ($landlordId){
                $q->where('landlord_id', $landlordId);
            });

        if ($property_id) {
            $expenseTransactions->where('property_id', $property_id);
        }

        $transactions = $transactions->merge($expenseTransactions->get());

        // Sort by date
        $transactions = $transactions->sortByDesc(function($t){
            return $t->created_at ?? $t->paid_at;
        });

        return view('landlord.financial.index', compact(
            'properties','property_id','location','month','year',
            'income','expense','profit','transactions'
        ));
    }

    public function exportPdf(Request $request)
{
    $landlordId = Auth::id();
    $property_id = $request->property_id;
    $location    = $request->location;
    $month       = $request->month ?? date('m');
    $year        = $request->year ?? date('Y');

    // Income
    $income = Payments::where('type','nyumba')
        ->whereYear('paid_at', $year)
        ->whereMonth('paid_at', $month)
        ->whereHas('lease.unit.property', fn($q) => $q->where('landlord_id', $landlordId))
        ->when($property_id, fn($q) => $q->whereHas('lease.unit', fn($q2) => $q2->where('property_id',$property_id)))
        ->sum('amount');

    // Expenses + system payments
    $expense = Expense::whereYear('created_at',$year)
        ->whereMonth('created_at',$month)
        ->whereHas('lease.unit.property', fn($q) => $q->where('landlord_id',$landlordId))
        ->when($property_id, fn($q) => $q->where('property_id',$property_id))
        ->sum('amount');

    $systemPayments = Payments::where('type','system')
        ->whereYear('paid_at',$year)
        ->whereMonth('paid_at',$month)
        ->whereHas('lease.unit.property', fn($q) => $q->where('landlord_id',$landlordId))
        ->when($property_id, fn($q) => $q->whereHas('lease.unit', fn($q2) => $q2->where('property_id',$property_id)))
        ->sum('amount');

    $totalExpenses = $expense + $systemPayments;
    $profit = $income - $totalExpenses;

    // Transactions
    $transactions = collect();

    $paymentTransactions = Payments::with(['lease.unit.property','lease.tenant'])
        ->whereYear('paid_at',$year)
        ->whereMonth('paid_at',$month)
        ->whereHas('lease.unit.property', fn($q) => $q->where('landlord_id',$landlordId))
        ->when($property_id, fn($q) => $q->whereHas('lease.unit', fn($q2) => $q2->where('property_id',$property_id)))
        ->get();


    $transactions = $transactions->merge($paymentTransactions);

    $expenseTransactions = Expense::with(['lease.unit.property'])
        ->whereYear('created_at',$year)
        ->whereMonth('created_at',$month)
        ->whereHas('lease.unit.property', fn($q) => $q->where('landlord_id',$landlordId))
        ->when($property_id, fn($q) => $q->where('property_id',$property_id))
        ->get();

    $transactions = $transactions->merge($expenseTransactions);

    $transactions = $transactions->sortByDesc(fn($t) => $t->created_at ?? $t->paid_at);

    // sasa PDF
    $pdf = \PDF::loadView('landlord.financial.pdf', compact(
        'income','totalExpenses','profit','transactions','month','year','property_id','location'
    ));

    return $pdf->download("financial-report-{$month}-{$year}.pdf");
}

}
