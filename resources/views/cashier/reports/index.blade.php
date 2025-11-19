@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
  <h3 class="mb-4">Cashier Reports</h3>

  {{-- Cards --}}
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="text-muted">Total Tenants</h6>
          <h3>{{ $tenantsCount }}</h3>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="text-muted">Total Invoices</h6>
          <h3>{{ $totalInvoices }}</h3>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="text-muted">Total Paid</h6>
          <h3>{{ number_format($totalPaid, 2) }}</h3>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h6 class="text-muted">Total Expenses</h6>
          <h3>{{ number_format($totalExpenses, 2) }}</h3>
        </div>
      </div>
    </div>
  </div>

  {{-- Table --}}
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h5 class="mb-3">Invoice Details</h5>
      <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('cashier.reports.exportPdf') }}" class="btn btn-sm btn-primary">
          <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
      </div>
      <div class="table-responsive">
        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th>Tenant Name</th>
              <th>Unit</th>
              <th>Property</th>
              <th>Invoice Amount</th>
              <th>Paid Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($invoiceDetails as $index => $row)
              <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $row['tenant_name'] }}</td>
                <td>{{ $row['unit_name'] }}</td>
                <td>{{ $row['property_name'] }}</td>
                <td>{{ number_format($row['amount_invoice'],2) }}</td>
                <td>{{ number_format($row['amount_paid'],2) }}</td>
               
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted">No data available</td></tr>
            @endforelse
          </tbody>

          @if($invoiceDetails->count())
          <tfoot>
            <tr class="table-secondary fw-bold">
              <td colspan="4" class="text-end">Totals</td>
              <td>{{ number_format($invoiceDetails->sum('amount_invoice'),2) }}</td>
              <td>{{ number_format($invoiceDetails->sum('amount_paid'),2) }}</td>
            </tr>
          </tfoot>
          @endif
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
