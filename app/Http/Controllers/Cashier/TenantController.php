<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $cashierCode = auth()->user()->code_id;

        $tenants = Tenant::with(['user' => fn($q) => $q
                          ->withTrashed(), 'landlord' => fn($q) => $q
                          ->withTrashed()])
                          ->whereHas('landlord', function($query) use ($cashierCode) 
                          {$query
                            ->whereNull('deleted_at')
                            ->where('code_id', $cashierCode);
            });

        // Apply filters
        if ($request->status) {
            $tenants->where('status', $request->status);
        }

        if ($request->search) {
            $tenants->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%')
                  ->orWhere('phone', 'like', '%'.$request->search.'%');
            });
        }

        // Order by user name
        $tenants = $tenants->get()->sortBy(fn($t) => $t->user?->name ?? '');

        return view('cashier.tenants.index', compact('tenants'));
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['user' => fn($q) => $q->withTrashed(), 'landlord' => fn($q) => $q->withTrashed()]);
        return view('cashier.tenants.show', compact('tenant'));
    }

    public function export($format)
    {
        $cashierCode = auth()->user()->code_id;

        $tenants = Tenant::with(['user' => fn($q) => $q->withTrashed(), 'landlord' => fn($q) => $q->withTrashed()])
            ->whereHas('landlord', function($query) use ($cashierCode) {
                $query->where('code_id', $cashierCode);
            })->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('cashier.tenants.export_pdf', compact('tenants'));
            return $pdf->download('tenants.pdf');
        }

        if ($format === 'csv') {
            $filename = 'tenants.csv';
            $handle = fopen($filename, 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Status', 'Landlord']);

            foreach ($tenants as $tenant) {
                fputcsv($handle, [
                    $tenant->user?->name ?? '',
                    $tenant->user?->email ?? '',
                    $tenant->user?->phone ?? '',
                    $tenant->user?->status ?? '',
                    $tenant->landlord?->name ?? ''
                ]);
            }

            fclose($handle);

            return response()->download($filename)->deleteFileAfterSend(true);
        }
    }
}
