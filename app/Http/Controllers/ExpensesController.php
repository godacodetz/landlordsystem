<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Property;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $landlord = auth()->user(); // current landlord

        // Pata properties za landlord huyu
        $properties = Property::where('owner_id', $landlord->id)->get();

        // Filters
        $property_id = $request->property_id;
        $location    = $request->location;
        $month       = $request->month ?? date('m');
        $year        = $request->year ?? date('Y');

        // Base query ya payments
        $query = Payments::with('invoice.property') // eager load
            ->whereHas('invoice.property', function($q) use ($landlord, $property_id, $location) {
                $q->where('owner_id', $landlord->id);

                if ($property_id) {
                    $q->where('id', $property_id);
                }

                if ($location) {
                    $q->where('location', $location);
                }
            })
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year);

        $transactions = $query->get();

        // Jumlisha income na expense
        $income  = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');
        $profit  = $income - $expense;

        return view('landlord.financial.index', compact(
            'landlord', 'properties', 'transactions',
            'income', 'expense', 'profit',
            'month', 'year', 'property_id', 'location'
        ));
    }

    public function exportPdf(Request $request)
    {
        $landlord = auth()->user();
        $month    = $request->month ?? date('m');
        $year     = $request->year ?? date('Y');
        $property_id = $request->property_id;
        $location    = $request->location;

        $transactions = Payments::with('invoice.property')
            ->whereHas('invoice.property', function($q) use ($landlord, $property_id, $location) {
                $q->where('owner_id', $landlord->id);

                if ($property_id) {
                    $q->where('id', $property_id);
                }

                if ($location) {
                    $q->where('location', $location);
                }
            })
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        $income  = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');
        $profit  = $income - $expense;

        $pdf = Pdf::loadView('landlord.financial.pdf', compact(
            'transactions', 'income', 'expense', 'profit', 'month', 'year', 'landlord'
        ));

        return $pdf->download("financial_report_{$month}_{$year}.pdf");
    }
}
