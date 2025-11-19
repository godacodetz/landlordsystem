@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 text-primary"><i class="bi bi-wallet2 me-1"></i> Expenses / Paid Out</h6>
        </div>

        @if($expenses->count() > 0)
            <div class="table-responsive p-2">
                <table class="table table-hover align-middle mb-0 small table-sm" id="expenses-table">
                    <thead class="bg-light text-secondary text-center">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $i => $expense)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ ucfirst($expense->title) }}</td>
                                <td>{{ $expense->description ? ucfirst($expense->description) : 'Paid for ' . $expense->title }}</td>
                                <td><strong>Tsh {{ number_format($expense->amount,2) }}</strong></td>
                                <td>{{ ucfirst($expense->status) }}</td>
                                <td>{{ $expense->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert shadow-sm m-3">
                <i class="bi bi-info-circle"></i> No expenses found.
            </div>
        @endif
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#expenses-table').DataTable({
        pageLength: 10,
        lengthMenu: [[5,10,25,50,100],[5,10,25,50,100]],
        pagingType: "full_numbers",
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search expenses...",
            paginate: {
                first: '<i class="bi bi-chevron-bar-left"></i>',
                previous: '<i class="bi bi-chevron-left"></i>',
                next: '<i class="bi bi-chevron-right"></i>',
                last: '<i class="bi bi-chevron-bar-right"></i>'
            }
        }
    });
});
</script>

<style>
/* Bigger rows */
#expenses-table tbody tr {
    min-height: 60px;
}
#expenses-table tbody td {
    padding-top: 1rem;
    padding-bottom: 1rem;
}

/* DataTables pagination buttons */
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
