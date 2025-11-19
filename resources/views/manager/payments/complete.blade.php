@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h6 class="mb-0 text-success"><i class="bi bi-check2-circle me-1 fs-5"></i> Completed Payments</h6>
        </div>

        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small table-sm" id="complete-payments-table">
                    <thead class="bg-light text-secondary text-center">
                        <tr>
                            <th>#</th>
                            <th>Invoice Ref</th>
                            <th>Tenant</th>
                            <th>Amount</th>
                            <th>Date Paid</th>
                        </tr>
                    </thead>
                    <tbody class="text-left">
                        @foreach($payments as $i => $payment)
                            <tr class="table-row">
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $payment->invoice->reference ?? 'N/A' }}</td>
                                <td>{{ $payment->invoice->tenant->user->name ?? 'N/A' }}</td>
                                <td><strong>{{ number_format($payment->amount,2) }} TZS</strong></td>
                                <td>{{ $payment->paid_at ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert shadow-sm m-3" style="background-color:#FFFEFA">
                <i class="bi bi-info-circle"></i> No complete payments found.
            </div>
        @endif
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#complete-payments-table').DataTable({
        pageLength: 5,
        lengthMenu: [[5,10,25,50,100],[5,10,25,50,100]],
        language: { search: "_INPUT_", searchPlaceholder: "Search payments..." },
        pagingType: "full_numbers",
        columnDefs: [{ orderable: false, targets: [] }],
        // Custom pagination with icons
        language: {
            paginate: {
                first: '<i class="bi bi-chevron-bar-left"></i>',
                previous: '<i class="bi bi-chevron-left"></i>',
                next: '<i class="bi bi-chevron-right"></i>',
                last: '<i class="bi bi-chevron-bar-right"></i>'
            },
            search: "_INPUT_",
            searchPlaceholder: "Search payments..."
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
    border: 1px solid #ddd; background-color: #fff; color: #28a745 !important; font-weight: 500;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #28a745 !important; color: #fff !important; border-color: #28a745 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #e6f4ea !important; color: #28a745 !important;
}

/* Bigger rows */
#complete-payments-table tbody tr {
    min-height: 60px;
}
#complete-payments-table tbody td {
    padding-top: 1rem;
    padding-bottom: 1rem;
}
</style>
@endsection
