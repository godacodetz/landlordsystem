@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h6 class="mb-0 text-warning"><i class="bi bi-receipt me-1 fs-5"></i> Partially Paid Invoices</h6>
        </div>

        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table id="partialInvoicesTable" class="table table-hover align-middle mb-0 small table-sm">
                    <thead class="bg-light text-secondary text-center">
                        <tr>
                            <th>#</th>
                            <th>Reference</th>
                            <th>Tenant</th>
                            <th>Qty (Months)</th>
                            <th>Amount</th>
                            <th>Paid Amount</th>
                            <th>Balance</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-left">
                        @foreach($invoices as $i => $invoice)
                            @php
                                $leaseStart = \Carbon\Carbon::parse($invoice->lease_start_date ?? now());
                                $leaseEnd = \Carbon\Carbon::parse($invoice->lease_end_date ?? now());
                                $qtyMonths = $leaseEnd->diffInMonths($leaseStart);
                                if ($leaseEnd->diffInDays($leaseStart) % 30 > 0) { $qtyMonths += 1; } // round up partial month
                            @endphp
                            <tr class="table-row">
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $invoice->reference }}</td>
                                <td>{{ $invoice->tenant->name ?? 'N/A' }}</td>
                                <td class="text-center">{{ $qtyMonths }}</td>
                                <td><strong>{{ number_format($invoice->amount, 2) }} TZS</strong></td>
                                <td><strong>{{ number_format($invoice->paid_amount, 2) }} TZS</strong></td>
                                <td><strong>{{ number_format($invoice->amount - $invoice->paid_amount, 2) }} TZS</strong></td>
                                <td class="text-center">
                                    <a href="{{ route('manager.invoices.unpaidshow', $invoice->id) }}" class="btn btn-sm btn-primary" title="View">
                                        <i class="bi bi-eye fs-6"></i>
                                    </a>
                                    <!-- Edit modal trigger -->
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editInvoiceModal{{ $invoice->id }}" title="Edit">
                                        <i class="bi bi-pencil fs-6"></i>
                                    </button>
                                    <form action="{{ route('manager.invoices.destroy', $invoice->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete invoice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bi bi-trash fs-6"></i>
                                        </button>
                                    </form>
                                    <a href="#" onclick="window.print()" class="btn btn-sm btn-secondary" title="Print">
                                        <i class="bi bi-printer fs-6"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Edit Invoice Modal -->
                            <div class="modal fade" id="editInvoiceModal{{ $invoice->id }}" tabindex="-1" aria-labelledby="editInvoiceLabel{{ $invoice->id }}" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <form action="{{ route('manager.invoices.update', $invoice->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="editInvoiceLabel{{ $invoice->id }}">Edit Invoice #{{ $invoice->reference }}</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                      <div class="mb-3">
                                        <label for="due_date_{{ $invoice->id }}" class="form-label">Due Date</label>
                                        <input type="date" class="form-control" name="due_date" id="due_date_{{ $invoice->id }}" value="{{ old('due_date', $invoice->due_date) }}" required>
                                      </div>
                                      <div class="mb-3">
                                        <label for="amount_{{ $invoice->id }}" class="form-label">Amount</label>
                                        <input type="number" class="form-control" name="amount" id="amount_{{ $invoice->id }}" value="{{ old('amount', $invoice->amount) }}" step="0.01" required>
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="submit" class="btn btn-primary">Update</button>
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                  </form>
                                </div>
                              </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert shadow-sm m-3" style="background-color:#FFFEFA">
                <i class="bi bi-info-circle"></i> No partially paid invoices found.
            </div>
        @endif
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#partialInvoicesTable').DataTable({
        pageLength: 10,
        lengthMenu: [[5,10,25,50],[5,10,25,50]],
        ordering: true,
        responsive: true,
        columnDefs: [{ orderable: false, targets: 7 }]
    });

    $('.table-row').hover(
        function() { $(this).addClass('shadow-sm'); },
        function() { $(this).removeClass('shadow-sm'); }
    );
});
</script>

<style>
.table-sm > :not(caption) > * > * { padding: .25rem .4rem; font-size: .85rem; }
.dataTables_wrapper .dataTables_paginate { justify-content: flex-end !important; margin-top: 0.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.25rem 0.5rem; margin-left: 0.1rem; margin-right: 0.1rem; border-radius: .25rem;
    border: 1px solid #ddd; background-color: #fff; color: #FFC107 !important; font-weight: 500;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #FFC107 !important; color: #fff !important; border-color: #FFC107 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #fff8e1 !important; color: #FFC107 !important;
}
</style>
@endsection
