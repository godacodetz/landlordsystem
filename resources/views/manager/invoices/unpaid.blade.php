@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h6 class="mb-0 text-danger"><i class="bi bi-exclamation-circle me-1 fs-5"></i> Unpaid Invoices</h6>
        </div>

        @if($invoices->count() > 0)
        <div class="table-responsive">
            <table id="unpaidInvoicesTable" class="table table-hover align-middle mb-0 small table-sm">
                <thead class="bg-light text-secondary text-center">
                    <tr>
                        <th>#</th>
                        <th>Reference</th>
                        <th>Tenant</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="text-left">
                    @foreach($invoices as $i => $invoice)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $invoice->reference }}</td>
                        <td>{{ $invoice->tenant->user->name ?? ($invoice->tenant->name ?? 'N/A') }}</td>
                        <td class="text-center"><strong>TZS {{ number_format($invoice->amount,2) }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($invoice->due_date ?? $invoice->created_at)->format('Y-m-d') }}</td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">{{ ucfirst($invoice->status ?? 'unpaid') }}</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary edit-btn"
                                data-id="{{ $invoice->id }}"
                                data-reference="{{ $invoice->reference }}"
                                data-amount="{{ $invoice->amount }}"
                                data-status="{{ $invoice->status }}"
                                data-due="{{ $invoice->due_date }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <a href="{{ route('manager.invoices.print', $invoice->id) }}" target="_blank" class="btn btn-sm btn-success" title="Print">
                                <i class="bi bi-printer fs-6"></i>
                            </a>

                            <form action="{{ route('manager.invoices.destroy', $invoice->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this invoice?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="bi bi-trash fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="alert shadow-sm m-3">
                <i class="bi bi-info-circle"></i> No unpaid invoices found.
            </div>
        @endif
    </div>
</div>

{{-- Modal for Editing Invoice --}}
<div class="modal fade" id="editInvoiceModal" tabindex="-1" aria-labelledby="editInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title" id="editInvoiceModalLabel"><i class="bi bi-pencil-square"></i> Edit Invoice</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="editInvoiceForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="invoice_id" name="invoice_id">

                    <div class="mb-3">
                        <label class="form-label">Reference</label>
                        <input type="text" id="reference" name="reference" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount (TZS)</label>
                        <input type="number" id="amount" name="amount" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" id="due_date" name="due_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // DataTables initialization
    $('#unpaidInvoicesTable').DataTable({
        pageLength: 10,
        lengthMenu: [[5,10,25,50],[5,10,25,50]],
        ordering: true,
        responsive: true,
        columnDefs: [{ orderable: false, targets: 6 }]
    });

    // Handle Edit Button Click
    $('.edit-btn').on('click', function() {
        const id = $(this).data('id');
        const reference = $(this).data('reference');
        const amount = $(this).data('amount');
        const status = $(this).data('status');
        const due = $(this).data('due');

        $('#invoice_id').val(id);
        $('#reference').val(reference);
        $('#amount').val(amount);
        $('#status').val(status);
        $('#due_date').val(due);

        $('#editInvoiceForm').attr('action', `/manager/invoices/${id}`);
        $('#editInvoiceModal').modal('show');
    });
});
</script>

<style>
.table-sm > :not(caption) > * > * { padding: .25rem .4rem; font-size: .85rem; }
.dataTables_wrapper .dataTables_paginate { justify-content: flex-end !important; margin-top: 0.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.25rem 0.5rem; margin: 0 0.1rem; border-radius: .25rem;
    border: 1px solid #ddd; background-color: #fff; color: #DC3545 !important; font-weight: 500;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #DC3545 !important; color: #fff !important; border-color: #DC3545 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #f8d7da !important; color: #DC3545 !important;
}
</style>
@endsection
