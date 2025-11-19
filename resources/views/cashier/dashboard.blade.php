@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<div class="container py-4">

    <h3 class="mb-4 fw-bold text-dark d-flex align-items-center">
        <i class="bi bi-cash-stack me-2 fs-4"></i>Cashier Dashboard
    </h3>

    {{-- Dashboard Cards --}}
    <div class="row mb-4 g-3">
        {{-- Total Payments --}}
        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card bg-success text-white text-center py-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-wallet2 me-1"></i> Total Payments</h6>
                    <h4 class="fw-bold">{{ number_format($totalPayments ?? 0, 2) }} TZS</h4>
                </div>
            </div>
        </div>

        {{-- Invoice Count --}}
        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card bg-primary text-white text-center py-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-file-earmark-text me-1"></i> Invoice Count</h6>
                    <h4 class="fw-bold">{{ $invoicesCount ?? 0 }}</h4>
                </div>
            </div>
        </div>

        {{-- Pending Invoices --}}
        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card bg-warning text-dark text-center py-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-clock-history me-1"></i> Pending Invoices</h6>
                    <h4 class="fw-bold">{{ $pendingInvoices ?? 0 }}</h4>
                </div>
            </div>
        </div>

        {{-- Recent Payments Count --}}
        <div class="col-md-3 col-sm-6">
            <div class="card dashboard-card bg-info text-white text-center py-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-graph-up-arrow me-1"></i> Recent Payments</h6>
                    <h4 class="fw-bold">{{ count($payments ?? []) }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Payments Table --}}
    <h5 class="mb-3 text-secondary mt-4 d-flex align-items-center">
        <i class="bi bi-list-ul me-1"></i> Recent Payments
    </h5>
    <div class="table-responsive p-2 mb-4">
        <table id="paymentsTable" class="table table-hover align-middle mb-0" style="font-size: .875rem;">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments ?? [] as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->tenant->name ?? 'Unknown' }}</td>
                        <td class="text-success fw-bold">{{ number_format($payment->amount, 2) }} TZS</td>
                        <td>{{ $payment->created_at?->format('d M Y H:i') ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $payment->status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($payment->status ?? 'Pending') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No payments found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Styles --}}
<style>
    .dashboard-card {
        border-radius: .75rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: all 0.3s ease-in-out;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    
    .dataTables_wrapper .dataTables_filter input {
        height: 30px; 
        font-size: .85rem;
        border: 1px solid #27CCF5;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background-color: #27CCF5 !important;
        color: #fff !important;
        border: none;
        border-radius: 4px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #1fb2d6 !important;
        color: #fff !important;
    }
</style>

{{-- DataTables --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#paymentsTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            order: [[3, "desc"]],
            lengthMenu: [5, 10, 25, 50],
            pageLength: 5,
            columnDefs: [
                { orderable: false, targets: [0,4] }
            ]
        });
    });
</script>
@endsection
