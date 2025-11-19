@extends('layouts.app')

@section('content')
{{-- CSS --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

{{-- CSS fix kwa dropdown --}}
<style>
    div.dataTables_wrapper {
        overflow: visible !important;
    }
    table.dataTable tbody td {
        overflow: visible !important;
    }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        
        {{-- Card Header --}}
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark">
                <i class="bi bi-cash-stack me-1 text-success"></i> Payments
            </h6>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-0 py-1 px-2 small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-sm p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table id="paymentsTable" class="table table-hover align-middle mb-0 small table-sm">
                <thead class="bg-light text-secondary text-center">
                    <tr>
                        <th>#</th>
                        <th>Tenant</th>
                        <th>Invoice Ref</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->tenant->user->name ?? 'N/A' }}</td>
                        <td>{{ $payment->invoice->reference ?? 'N/A' }}</td>
                        <td>TZS {{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->status === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif($payment->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('Y-m-d H:i') : 'N/A' }}</td>
                        <td>
                            {{-- Action dropdown --}}
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical fs-5"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <a class="dropdown-item" href="{{ url('payments.show', $payment->id) }}">
                                            <i class="bi bi-eye me-1 text-primary"></i> View
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('payments.pdf', $payment->id) }}">
                                            <i class="bi bi-file-earmark-pdf me-1 text-danger"></i> PDF
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('payments.csv', $payment->id) }}">
                                            <i class="bi bi-file-earmark-spreadsheet me-1 text-success"></i> CSV
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox me-1"></i> No payments found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function () {
        $('#paymentsTable').DataTable({
            paging: true,
            lengthChange: true,
            searching: true,
            ordering: true,
            info: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search payments..."
            }
        });
    });
</script>
@endsection
