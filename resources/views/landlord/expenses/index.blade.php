@extends('layouts.app')

@section('content')
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    label { font-weight: 600; color: #333; }
    .modal-content { border-radius: 15px; }
    .modal-header { background: #0dcaf0; color: white; border-top-left-radius: 15px; border-top-right-radius: 15px; }
    .modal-footer { border-top: none; }
</style>

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0 text-primary fw-bold"><i class="bi bi-wallet2"></i> Expenses</h6>
            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                <i class="bi bi-plus-circle fs-6"></i> Add Expense
            </button>
        </div>

        <div class="card-body">
            <ul class="nav nav-tabs mb-3" id="expenseTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">Active Expenses</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="deleted-tab" data-bs-toggle="tab" data-bs-target="#deleted" type="button" role="tab">Deleted Expenses</button>
                </li>
            </ul>

            <div class="tab-content" id="expenseTabsContent">
                <div class="tab-pane fade show active" id="active" role="tabpanel">
                    <div class="table-responsive">
                        <table id="activeExpensesTable" class="table table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Title</th>
                                    <th>Lease</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expenses->whereNull('deleted_at') as $expense)
                                <tr id="expenseRow{{ $expense->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $expense->title }}</td>
                                    <td>{{ $expense->lease->tenant->name ?? 'N/A' }} - {{ $expense->lease->property->name ?? 'N/A' }}</td>
                                    <td>{{ number_format($expense->amount, 2) }}</td>
                                    <td>{{ ucfirst($expense->type) }}</td>
                                    <td>{{ ucfirst($expense->status) }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning editExpenseBtn" data-id="{{ $expense->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('landlord.expenses.destroy', $expense->id) }}" method="POST" class="d-inline deleteForm">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="deleted" role="tabpanel">
                    <div class="table-responsive">
                        <table id="deletedExpensesTable" class="table table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Title</th>
                                    <th>Lease</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expenses->whereNotNull('deleted_at') as $expense)
                                <tr id="expenseRow{{ $expense->id }}" class="table-danger text-decoration-line-through">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $expense->title }}</td>
                                    <td>{{ $expense->lease->tenant->name ?? 'N/A' }} - {{ $expense->lease->property->name ?? 'N/A' }}</td>
                                    <td>{{ number_format($expense->amount, 2) }}</td>
                                    <td>{{ ucfirst($expense->type) }}</td>
                                    <td>{{ ucfirst($expense->status) }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('landlord.expenses.restore', $expense->id) }}" method="POST" class="d-inline restoreForm">
                                            @csrf @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-arrow-clockwise"></i></button>
                                        </form>
                                        <form action="{{ route('landlord.expenses.forceDelete', $expense->id) }}" method="POST" class="d-inline forceDeleteForm">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-x-circle"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ADD EXPENSE MODAL --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <form id="addExpenseForm">@csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Lease (optional)</label>
                        <select name="lease_id" class="form-select leaseSelect">
                            <option value="">-- Select Lease --</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}">{{ $lease->tenant->name ?? 'N/A' }} - {{ $lease->property->name ?? 'N/A' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Type</label>
                        <select name="type" class="form-select">
                            <option value="nyumba">Nyumba</option>
                            <option value="system">System</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Close</button>
                    <button type="submit" class="btn btn-info fw-bold"><i class="bi bi-check-circle"></i> Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT EXPENSE MODAL --}}
<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <form id="editExpenseForm">@csrf @method('PUT')
                <input type="hidden" id="editExpenseId">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" id="editTitle" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Lease (optional)</label>
                        <select name="lease_id" id="editLeaseId" class="form-select leaseSelect">
                            <option value="">-- Select Lease --</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}">{{ $lease->tenant->name ?? 'N/A' }} - {{ $lease->property->name ?? 'N/A' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Amount</label>
                        <input type="number" step="0.01" id="editAmount" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Type</label>
                        <select name="type" id="editType" class="form-select">
                            <option value="nyumba">Nyumba</option>
                            <option value="system">System</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="editStatus" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Close</button>
                    <button type="submit" class="btn btn-info fw-bold"><i class="bi bi-check-circle"></i> Update Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // ✅ Initialize DataTables
    $('#activeExpensesTable, #deletedExpensesTable').DataTable({
        pageLength: 10,
        language: { searchPlaceholder: "Search..." }
    });

    // ✅ Initialize Select2 kwa modals zote
    function initSelect2(modal) {
        modal.find('.leaseSelect').select2({
            dropdownParent: modal,
            width: '100%',
            placeholder: '-- Select Lease --',
            allowClear: true
        });
    }

    // On modal show, initialize select2 ndani yake
    $('#addExpenseModal, #editExpenseModal').on('shown.bs.modal', function() {
        initSelect2($(this));
    });

    // ✅ Add Expense
    $('#addExpenseForm').submit(function(e) {
        e.preventDefault();
        $.post("{{ route('landlord.expenses.store') }}", $(this).serialize(), function() {
            $('#addExpenseModal').modal('hide');
            location.reload();
        }).fail(() => alert('❌ Failed to add expense'));
    });

    // ✅ Edit Expense button click
    $(document).on('click', '.editExpenseBtn', function() {
        let id = $(this).data('id');
        $.get(`/landlord/expenses/${id}/edit`, function(res) {
            $('#editExpenseId').val(res.id);
            $('#editTitle').val(res.title);
            $('#editLeaseId').val(res.lease_id).trigger('change');
            $('#editAmount').val(res.amount);
            $('#editType').val(res.type).trigger('change');
            $('#editStatus').val(res.status).trigger('change');
            $('#editExpenseModal').modal('show');
        }).fail(() => alert('❌ Failed to fetch expense data'));
    });

    // ✅ Update Expense
    $('#editExpenseForm').submit(function(e) {
        e.preventDefault();
        let id = $('#editExpenseId').val();
        $.ajax({
            url: `/landlord/expenses/${id}`,
            type: 'POST',
            data: $(this).serialize() + '&_method=PUT',
            success: function(response) {
                $('#editExpenseModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('❌ Failed to update expense: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    });

    // ✅ Delete / Restore / Force Delete
    $('.deleteForm, .restoreForm, .forceDeleteForm').submit(function(e) {
        e.preventDefault();
        $.post($(this).attr('action'), $(this).serialize(), () => location.reload())
         .fail(() => alert('❌ Action failed'));
    });
});
</script>

@endsection
