@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Expenses</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="bi bi-plus-circle"></i> Add New Expense
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="expensesTable" class="table table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Lease</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <tr>
                        <th><input type="text" class="form-control form-control-sm" placeholder="Search Title"></th>
                        <th><input type="text" class="form-control form-control-sm" placeholder="Search Lease"></th>
                        <th><input type="text" class="form-control form-control-sm" placeholder="Search Amount"></th>
                        <th><input type="text" class="form-control form-control-sm" placeholder="Search Type"></th>
                        <th><input type="text" class="form-control form-control-sm" placeholder="Search Status"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                    <tr>
                        <td>{{ $expense->title }}</td>
                        <td>{{ $expense->lease->tenant->name ?? 'N/A' }} - {{ $expense->lease->property->name ?? 'N/A' }}</td>
                        <td>{{ number_format($expense->amount, 2) }}</td>
                        <td>{{ ucfirst($expense->type) }}</td>
                        <td>{{ ucfirst($expense->status) }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning py-0 px-1 editExpenseBtn" 
                                    data-id="{{ $expense->id }}" 
                                    data-title="{{ $expense->title }}" 
                                    data-lease="{{ $expense->lease_id }}" 
                                    data-amount="{{ $expense->amount }}" 
                                    data-type="{{ $expense->type }}" 
                                    data-status="{{ $expense->status }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            <form action="{{ route('landlord.expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger py-0 px-1" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Expense Modal --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{ route('landlord.expenses.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter expense title" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lease (optional)</label>
                            <select name="lease_id" class="form-select">
                                <option value="">-- Select Lease --</option>
                                @foreach($leases as $lease)
                                    <option value="{{ $lease->id }}">
                                        {{ $lease->tenant->name ?? 'N/A' }} - {{ $lease->property->name ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter amount" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="nyumba">Nyumba</option>
                                <option value="system">System</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary"><i class="bi bi-check-circle"></i> Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Expense Modal --}}
<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="editExpenseForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lease (optional)</label>
                            <select name="lease_id" id="editLease" class="form-select">
                                <option value="">-- Select Lease --</option>
                                @foreach($leases as $lease)
                                    <option value="{{ $lease->id }}">
                                        {{ $lease->tenant->name ?? 'N/A' }} - {{ $lease->property->name ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" id="editAmount" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="type" id="editType" class="form-select">
                                <option value="nyumba">Nyumba</option>
                                <option value="system">System</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" id="editStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-info"><i class="bi bi-check-circle"></i> Update Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#expensesTable').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        pageLength: 10,
        lengthMenu: [5,10,25,50,100],
        columnDefs: [{ orderable: false, targets: 5 }]
    });

    // Column-specific search
    $('#expensesTable thead tr:eq(1) th').each(function (i) {
        $('input', this).on('keyup change clear', function () {
            if (table.column(i).search() !== this.value) {
                table.column(i).search(this.value).draw();
            }
        });
    });

    // Edit modal populate
    $('.editExpenseBtn').on('click', function() {
        let id = $(this).data('id');
        $('#editTitle').val($(this).data('title'));
        $('#editLease').val($(this).data('lease'));
        $('#editAmount').val($(this).data('amount'));
        $('#editType').val($(this).data('type'));
        $('#editStatus').val($(this).data('status'));
        $('#editExpenseForm').attr('action', '/landlord/expenses/' + id);
        $('#editExpenseModal').modal('show');
    });
});
</script>
@endsection
