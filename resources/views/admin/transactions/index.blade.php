@extends('layouts.app')

@section('content')
<!-- CSS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-currency-dollar me-1"></i> Transactions</h6>
            <button class="btn btn-primary btn-sm" id="addTransactionBtn">
                <i class="bi bi-plus-circle"></i> Add Transaction
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive p-2">
                <table id="transactionsTable" class="table table-hover table-sm align-middle mb-0" style="font-size:.85rem;">
                    <thead class="bg-light text-secondary text-uppercase">
                        <tr>
                            <th>#</th>
                            <th>Landlord</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tx->landlord->name ?? 'N/A' }}</td>
                            <td>{{ $tx->description ?? '-' }}</td>
                            <td><strong>Tsh {{ number_format($tx->amount, 2) }}</strong></td>
                            <td>{{ ucfirst($tx->method) }}</td>
                            <td>{{ $tx->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light py-0 px-1 me-1 editBtn"
                                    data-id="{{ $tx->id }}"
                                    data-landlord="{{ $tx->landlord_id }}"
                                    data-description="{{ $tx->description }}"
                                    data-amount="{{ $tx->amount }}"
                                    data-method="{{ $tx->method }}">
                                    <i class="bi bi-pencil-square text-warning fs-6"></i>
                                </button>
                                <form action="{{ route('admin.transactions.destroy', $tx->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light py-0 px-1 deleteBtn">
                                        <i class="bi bi-trash text-danger fs-6"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No transactions found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ADD/EDIT MODAL --}}
<div class="modal fade" id="transactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="transactionForm">
                @csrf
                <input type="hidden" name="transaction_id" id="transaction_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Transaction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Landlord</label>
                        <select name="landlord_id" id="landlord_id" class="form-select select2 w-100" required>
                            <option value="">Select Landlord...</option>
                            @foreach($landlords as $landlord)
                                <option value="{{ $landlord->id }}">{{ $landlord->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" id="description" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Method</label>
                        <select name="method" id="method" class="form-select" required>
                            <option value="">Select Method...</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="bank">Bank Transfer</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Close</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn"><i class="bi bi-check-circle"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(function() {

    // Initialize DataTable
    $('#transactionsTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthMenu: [5,10,25,50],
        pageLength: 10,
        columnDefs: [{ orderable: false, targets: 6 }]
    });

    // Initialize Select2 inside modal
    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({ dropdownParent: $(this) });
    });

    // Open Add Modal
    $('#addTransactionBtn').click(function(){
        $('#transactionForm')[0].reset();
        $('#transaction_id').val('');
        $('#transactionModal .modal-title').html('<i class="bi bi-plus-circle"></i> Add Transaction');
        $('#transactionModal').modal('show');
    });

    // Open Edit Modal
    $('.editBtn').click(function(){
        $('#transaction_id').val($(this).data('id'));
        $('#landlord_id').val($(this).data('landlord')).trigger('change');
        $('#description').val($(this).data('description'));
        $('#amount').val($(this).data('amount'));
        $('#method').val($(this).data('method'));

        $('#transactionModal .modal-title').html('<i class="bi bi-pencil-square"></i> Edit Transaction');
        $('#transactionModal').modal('show');
    });

    // Submit Add/Edit via AJAX
    $('#transactionForm').submit(function(e){
        e.preventDefault();

        let id = $('#transaction_id').val();
        let url = id ? `/admin/transactions/${id}` : `/admin/transactions`;
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function(res){
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                    toast: true,
                    position: 'top-end',
                    timer: 1500,
                    showConfirmButton: false
                });
                $('#transactionModal').modal('hide');
                location.reload();
            },
            error: function(xhr){
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Something went wrong',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    });

    // SweetAlert Delete confirm
    $('.deleteBtn').click(function(){
        let form = $(this).closest('form');
        Swal.fire({
            title: 'Delete Transaction?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if(result.isConfirmed){
                form.submit();
            }
        });
    });

});
</script>
@endsection
