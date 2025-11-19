<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\Property;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class ManagerReportController extends Controller
{
    // helper function ku-get landlord_id
    private function getLandlordId($user)
    {
        return \App\Models\User::where('role', 'landlord')
            ->where('code_id', $user->code_id)
            ->value('id');
    }

    // helper function ku-build payments query
    private function buildPaymentsQuery($landlordId, $propertyId = null, $month = null, $year = null)
    {
        $query = Payments::with('invoice')
            ->whereHas('invoice', function ($q) use ($landlordId, $propertyId) {
                $q->where('landlord_id', $landlordId);
                if ($propertyId) {
                    $q->where('property_id', $propertyId);
                }
            });

        if ($month) $query->whereMonth('paid_at', $month);
        if ($year) $query->whereYear('paid_at', $year);

        return $query;
    }

   //use App\Models\Expense; // hakikisha ume-import

public function financial(Request $request)
{
    $user = $request->user();
    $landlordId = $this->getLandlordId($user);

    $properties = Property::where('landlord_id', $landlordId)->get();
    $propertyId = $request->input('property_id');
    $month      = $request->input('month', date('m'));
    $year       = $request->input('year', date('Y'));

    $payments = $this->buildPaymentsQuery($landlordId, $propertyId, $month, $year)->get();

    $income = $payments->sum('amount');

    // calculate expenses
    $expenseQuery = Expense::where('landlord_id', $landlordId);
    if ($propertyId) $expenseQuery->where('property_id', $propertyId);
    if ($month) $expenseQuery->whereMonth('created_at', $month); // assumes column name spent_at
    if ($year)  $expenseQuery->whereYear('created_at', $year);
    $expense = $expenseQuery->sum('amount');

    $profit  = $income - $expense;

    return view('manager.reports.financial', compact(
        'properties','propertyId','month','year','payments','income','expense','profit'
    ));
}

public function financialPdf(Request $request)
{
    $user = $request->user();
    $landlordId = $this->getLandlordId($user);

    $propertyId = $request->input('property_id');
    $month      = $request->input('month', date('m'));
    $year       = $request->input('year', date('Y'));

    $payments = $this->buildPaymentsQuery($landlordId, $propertyId, $month, $year)->get();
    $income = $payments->sum('amount');

    // calculate expenses
    $expenseQuery = Expense::where('landlord_id', $landlordId);
    if ($propertyId) $expenseQuery->where('property_id', $propertyId);
    if ($month) $expenseQuery->whereMonth('created_at', $month);
    if ($year)  $expenseQuery->whereYear('created_at', $year);
    $expense = $expenseQuery->sum('amount');

    $profit = $income - $expense;
    $landlord = User::where('role', 'landlord')
                    ->where('code_id', $user->code_id)
                    ->first();

    $pdf = Pdf::loadView('manager.reports.financial_pdf', [
        'payments' => $payments,
        'income'   => $income,
        'expense'  => $expense,
        'profit'   => $profit,
        'month'    => $month,
        'year'     => $year,
        'user'     => $user,
        'landlord_name' => $user->business_name ?? $user->name, // au jina la landlord halisi
    ]);

    return $pdf->download('financial-report.pdf');
}
    public function financialCsv(Request $request)
    {
        $user = $request->user();
        $landlordId = $this->getLandlordId($user);

        $propertyId = $request->input('property_id');
        $month      = $request->input('month', date('m'));
        $year       = $request->input('year', date('Y'));

        $payments = $this->buildPaymentsQuery($landlordId, $propertyId, $month, $year)->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="financial-report.csv"',
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['#','Date','Reference','Amount']);
            foreach($payments as $i => $p) {
                fputcsv($file, [
                    $i+1,
                    $p->paid_at,
                    $p->invoice->reference ?? 'N/A',
                    $p->amount
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }


    // Tenant Report

     public function tenants(Request $request)
    {
        $user = $request->user();
        $codeId = $user->code_id;

        // landlord_id ya manager huyu
        $landlordId = User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        // properties za landlord
        $properties = Property::where('landlord_id', $landlordId)->get();

        $propertyId = $request->input('property_id');

        // tenants wa landlord huyu
        $tenantsQuery = Tenant::with('property')
            ->where('landlord_id', $landlordId)
            ->whereNull('deleted_at' )
            ->orderBy('created_at', 'desc');

        if ($propertyId) {
            $tenantsQuery->where('property_id', $propertyId);
        }

        $tenants = $tenantsQuery->get();

        return view('manager.reports.tenants', compact(
            'properties', 'tenants', 'propertyId'
        ));
    }

    // Export tenants PDF
    public function tenantsPdf(Request $request)
    {
        $user = $request->user();
        $codeId = $user->code_id;

        $landlordId = User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $propertyId = $request->input('property_id');

        $tenantsQuery = Tenant::with('property')
            ->where('landlord_id', $landlordId);

        if ($propertyId) {
            $tenantsQuery->where('property_id', $propertyId);
        }

        $tenants = $tenantsQuery->get();

        $pdf = Pdf::loadView('manager.reports.tenants_pdf', [
            'tenants' => $tenants,
        ]);

        return $pdf->download('tenants-report.pdf');
    }

    // Export tenants CSV
    public function tenantsCsv(Request $request)
    {
        $user = $request->user();
        $codeId = $user->code_id;

        $landlordId = User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $propertyId = $request->input('property_id');

        $tenantsQuery = Tenant::with('property')
            ->where('landlord_id', $landlordId);

        if ($propertyId) {
            $tenantsQuery->where('property_id', $propertyId);
        }

        $tenants = $tenantsQuery->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tenants-report.csv"',
        ];

        $callback = function() use ($tenants) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['#', 'Name', 'Phone', 'Email', 'Property']);
            foreach ($tenants as $i => $t) {
                fputcsv($file, [
                    $i+1,
                    $t->name,
                    $t->phone,
                    $t->email ?? 'N/A',
                    $t->property->name ?? 'N/A',
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
    


    // ManagerReportController.php

public function properties(Request $request)
{
    $user = $request->user();
    $codeId = $user->code_id;

    $landlordId = \App\Models\User::where('role', 'landlord')
        ->where('code_id', $codeId)
        ->value('id');

    $name = $request->input('name');

    $properties = Property::withCount('tenants')
        ->where('landlord_id', $landlordId)
        ->when($name, fn($q) => $q->where('name','like','%'.$name.'%'))
        ->get();

    return view('manager.reports.properties', compact('properties','name'));
}
       // Properties PDF
    public function propertiesPdf(Request $request)
    {
        $user = $request->user();
        $codeId = $user->code_id;

        $landlordId = \App\Models\User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $name = $request->input('name');

        $properties = Property::withCount('tenants')
            ->where('landlord_id', $landlordId)
            ->when($name, fn($q) => $q->where('name','like','%'.$name.'%'))
            ->get();

        $pdf = Pdf::loadView('manager.reports.properties_pdf', [
            'properties' => $properties,
            'name' => $name
        ]);

        return $pdf->download('properties-report.pdf');
    }

    // Properties CSV
    public function propertiesCsv(Request $request)
    {
        $user = $request->user();
        $codeId = $user->code_id;

        $landlordId = \App\Models\User::where('role', 'landlord')
            ->where('code_id', $codeId)
            ->value('id');

        $name = $request->input('name');

        $properties = Property::withCount('tenants')
            ->where('landlord_id', $landlordId)
            ->when($name, fn($q) => $q->where('name','like','%'.$name.'%'))
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="properties-report.csv"',
        ];

        $callback = function() use ($properties) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['#', 'Name', 'Address', 'Tenants']);
            foreach ($properties as $i => $p) {
                fputcsv($file, [
                    $i+1,
                    $p->name,
                    $p->address ?? 'N/A',
                    $p->tenants_count ?? 0
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
