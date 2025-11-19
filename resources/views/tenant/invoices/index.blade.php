@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-receipt me-1"></i> My Invoices</h6>
    </div>

    <div class="table-responsive">
        <table id="invoicesTable" class="table table-striped table-hover table-sm align-middle">
            <thead class="table">
                <tr>
                    <th><i class="bi bi-hash"></i> #</th>
                    <th><i class="bi bi-building"></i> Property</th>
                    <th class="text-end"><i class="bi bi-currency-dollar"></i> Amount</th>
                    <th class="text-end"><i class="bi bi-wallet2"></i> Paid</th>
                    <th class="text-end"><i class="bi bi-calculator"></i> Balance</th>
                    <th><i class="bi bi-info-circle"></i> Status</th>
                    <th><i class="bi bi-calendar-event"></i> Due Date</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalAmount = 0;
                    $totalPaid = 0;
                    $totalBalance = 0;
                @endphp
                @foreach($invoices as $invoice)
                    @php
                        $totalAmount += $invoice->amount;
                        $totalPaid += $invoice->paid_amount;
                        $totalBalance += $invoice->balance;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $invoice->lease->property->name ?? 'N/A' }}</td>
                        <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                        <td class="text-end">{{ number_format($invoice->paid_amount, 2) }}</td>
                        <td class="text-end">{{ number_format($invoice->balance, 2) }}</td>
                        <td>
                            @if($invoice->balance <= 0)
                                <span class="badge bg-success">Paid</span>
                            @elseif(\Carbon\Carbon::parse($invoice->due_date)->isPast())
                                <span class="badge bg-danger">Overdue</span>
                            @else
                                <span class="badge bg-warning text-dark">Unpaid</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2" class="text-end">Totals:</td>
                    <td class="text-end">{{ number_format($totalAmount, 2) }}</td>
                    <td class="text-end">{{ number_format($totalPaid, 2) }}</td>
                    <td class="text-end">{{ number_format($totalBalance, 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Initialize DataTables -->
<script>
$(document).ready(function() {
    $('#invoicesTable').DataTable({
        "paging": true,
        "pageLength": 10,
        "lengthMenu": [5, 10, 25, 50],
        "searching": true,
        "ordering": true,
        "order": [[0, "desc"]],
        "info": true,
        "columnDefs": [
            { "orderable": true, "targets": "_all" } // allow sorting on all columns
        ],
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ invoices",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Prev"
            }
        }
    });
});
</script>
@endsection
