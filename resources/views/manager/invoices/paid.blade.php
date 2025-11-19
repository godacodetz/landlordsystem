@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h6 class="mb-0 text-primary"><i class="bi bi-invoice-fill me-1 fs-5"></i> Paid Invoices</h6>
        </div>

        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small table-sm" id="paid-invoices-table">
                    <thead class="bg-light text-secondary text-center">
                        <tr>
                            <th>#</th>
                            <th>Reference</th>
                            <th>Tenant</th>
                            <th>Amount</th>
                            <th>Paid Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-left">
                        @foreach($invoices as $i => $invoice)
                            <tr class="table-row">
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $invoice->reference }}</td>
                                <td>{{ $invoice->tenant->user->name ?? 'N/A' }}</td>
                                <td><strong>{{ number_format($invoice->amount, 2) }} TZS</strong></td>
                                <td>{{ $invoice->updated_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('manager.invoices.paid.view', $invoice->id) }}" class="btn btn-sm btn-primary" title="View">
                                        <i class="bi bi-eye fs-6"></i>
                                    </a>
                                    <form action="{{ route('manager.invoices.destroy', $invoice->id) }}" 
                                          method="POST" class="d-inline" onsubmit="return confirm('Delete invoice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bi bi-trash fs-6"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('manager.invoices.paid.download', $invoice->id) }}"  class="btn btn-sm btn-secondary" title="Print">
                                        <i class="bi bi-printer fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert  shadow-sm m-3" style="background-color:#FFFEFA" >
                <i class="bi bi-info-circle"></i> No paid invoices found.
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
    $('#paid-invoices-table').DataTable({
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, 100],[5, 10, 25, 50, 100]],
        ordering: true,
        searching: true,
        responsive: true,
        language: {
            lengthMenu: "Show _MENU_ entries per page",
            search: "Search:",
            zeroRecords: "No matching records found",
            info: "Showing _START_ to _END_ of _TOTAL_ invoices",
            infoEmpty: "No records available",
            infoFiltered: "(filtered from _MAX_ total invoices)"
        }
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
    border: 1px solid #ddd; background-color: #fff; color: #0d6efd !important; font-weight: 500;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #0d6efd !important; color: #fff !important; border-color: #0d6efd !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #e7f1ff !important; color: #0d6efd !important;
}
</style>
@endsection
