@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <h6 class="mb-0 text-warning"><i class="bi bi-exclamation-circle me-1 fs-5"></i> Incomplete Payments</h6>
        </div>

        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small table-sm" id="incomplete-payments-table">
                    <thead class="bg-light text-secondary text-center">
                        <tr>
                            <th>#</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-left">
                        @foreach($payments as $index => $payment)
                            <tr class="table-row">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ ucfirst($payment->status) }}</td>
                                <td><strong>{{ number_format($payment->amount, 2) }}</strong></td>
                                <td>{{ ucfirst($payment->type) }}</td>
                                <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('manager.payments.edit', $payment->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="bi bi-pencil fs-6"></i>
                                    </a>
                                    <form action="{{ route('manager.payments.destroy', $payment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this payment?')">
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
            <div class="alert  shadow-sm m-3"  style = "background-color:#FFFEFA">
                <i class="bi bi-info-circle"></i> No incomplete payments found.
            </div>
        @endif
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#incomplete-payments-table').DataTable({
        pageLength: 5,
        lengthMenu: [[5,10,25,50,100],[5,10,25,50,100]],
        language: { search: "_INPUT_", searchPlaceholder: "Search payments..." },
        pagingType: "full_numbers",
        columnDefs: [{ orderable: false, targets: 5 }],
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
