<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Property;
use Barryvdh\DomPDF\Facade\Pdf; // Dompdf
use Illuminate\Support\Facades\Response;

class ManagerReportController extends Controller
{
    public function financial(Request $request)
    {
        // tafuta property za landlord based on code_id
        $user = $request->user();
        $codeId = $user->code_id;

        // landlord_id ya manager huyu (kwa mfano)
        $landlordId = \App\Models\User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $properties = Property::where('landlord_id', $landlordId)->get();

        $propertyId = $request->input('property_id');
        $month      = $request->input('month', date('m'));
        $year       = $request->input('year', date('Y'));

        // base query ya payments
        $paymentsQuery = Payments::with('invoice')
            ->whereHas('invoice', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            });

        if ($propertyId) {
            $paymentsQuery->where('property_id', $propertyId);
        }
        if ($month) {
            $paymentsQuery->whereMonth('paid_at', $month);
        }
        if ($year) {
            $paymentsQuery->whereYear('paid_at', $year);
        }

        $payments = $paymentsQuery->get();

        $income = $payments->sum('amount');
        $expense = 0; // kama una model ya expense ongeza hapa
        $profit = $income - $expense;

        return view('manager.reports.financial', compact(
            'properties','propertyId','month','year','payments','income','expense','profit'
        ));
    }

    public function financialPdf(Request $request)
    {
        // pata data sawa na financial()
        $user = $request->user();
        $codeId = $user->code_id;

        $landlordId = \App\Models\User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $propertyId = $request->input('property_id');
        $month      = $request->input('month', date('m'));
        $year       = $request->input('year', date('Y'));

        $paymentsQuery = Payments::with('invoice')
            ->whereHas('invoice', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            });

        if ($propertyId) {
            $paymentsQuery->where('property_id', $propertyId);
        }
        if ($month) {
            $paymentsQuery->whereMonth('paid_at', $month);
        }
        if ($year) {
            $paymentsQuery->whereYear('paid_at', $year);
        }

        $payments = $paymentsQuery->get();

        $income = $payments->sum('amount');
        $expense = 0;
        $profit = $income - $expense;

        $pdf = Pdf::loadView('manager.reports.financial_pdf', [
            'payments'=>$payments,
            'income'=>$income,
            'expense'=>$expense,
            'profit'=>$profit,
            'month'=>$month,
            'year'=>$year
        ]);

        return $pdf->download('financial-report.pdf');
    }

    public function financialCsv(Request $request)
    {
        // pata data sawa na financial()
        $user = $request->user();
        $codeId = $user->code_id;

        $landlordId = \App\Models\User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $propertyId = $request->input('property_id');
        $month      = $request->input('month', date('m'));
        $year       = $request->input('year', date('Y'));

        $paymentsQuery = Payment::with('invoice')
            ->whereHas('invoice', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            });

        if ($propertyId) {
            $paymentsQuery->where('property_id', $propertyId);
        }
        if ($month) {
            $paymentsQuery->whereMonth('paid_at', $month);
        }
        if ($year) {
            $paymentsQuery->whereYear('paid_at', $year);
        }

        $payments = $paymentsQuery->get();

        // tengeneza csv
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="financial-report.csv"',
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            // header row
            fputcsv($file, ['#','Date','Reference','Amount']);
            foreach($payments as $i=>$p) {
                fputcsv($file, [
                    $i+1,
                    $p->paid_at,
                    $p->reference ?? 'N/A',
                    $p->amount
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
