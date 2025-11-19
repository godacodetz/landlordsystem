@extends('layouts.app')

@section('content')
{{-- CSS Libraries --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">

<div class="container-fluid py-3">
    <div class="card shadow-sm border-0">

        {{-- HEADER --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0">
                <i class="bi bi-receipt text-info"></i> Invoices
            </h6>
            <button class="btn btn-sm text-white" style="background-color:#27CCF5" id="openAddInvoice">
                <i class="bi bi-plus-circle fs-6"></i> Add Invoice
            </button>
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-2 mx-3" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-2 mx-3" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TABLE --}}
        <div class="table-responsive p-3">
            <table id="invoicesTable" class="table table-hover align-middle text-center">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th>#</th>
                        <th>Tenant</th>
                        <th>Unit</th>
                        <th>Reference</th>
                        <th>Amount (Tsh)</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $i => $invoice)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $invoice->tenant?->user?->name ?? '-' }}</td>
                        <td>{{ $invoice->tenant?->unit?->unit_number ?? '-' }}</td>
                        <td>{{ $invoice->reference ?? '-' }}</td>
                        <td class="fw-semibold text-success">{{ number_format($invoice->amount ?? 0, 0) }}</td>
                        <td>{{ number_format($invoice->balance ?? 0, 0) }}</td>
                        <td>
                            <span class="badge bg-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'pending' ? 'warning text-dark' : 'danger') }}">
                                {{ ucfirst($invoice->status ?? 'N/A') }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($invoice->due_date ?? now())->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('landlord.invoices.show', $invoice->id) }}" class="btn btn-sm ">
                                <i class="bi bi-eye fs-6"></i>
                            </a>
                            <button class="btn btn-sm  editBtn"
                                data-id="{{ $invoice->id }}"
                                data-amount="{{ $invoice->amount }}"
                                data-due="{{ $invoice->due_date }}"
                                data-balance="{{ $invoice->balance }}"
                                data-status="{{ $invoice->status }}">
                                <i class="bi bi-pencil fs-6"></i>
                            </button>
                            <button class="btn btn-sm  deleteBtn" data-id="{{ $invoice->id }}">
                                <i class="bi bi-trash fs-6"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="9" class="text-muted">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form id="invoiceForm" method="POST">
                @csrf
                <input type="hidden" id="invoice_id" name="invoice_id">
                <input type="hidden" id="lease_id" name="lease_id">
                <input type="hidden" id="unit_id" name="unit_id">


                <div class="modal-header">
                    <h6 class="modal-title" id="invoiceModalTitle">
                        <i class="bi bi-plus-circle text-info"></i> Add Invoice
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tenant</label>
                        <select id="tenant_id" name="tenant_id" class="form-select select2 w-100" required>
                            <option value="">-- Select Tenant --</option>
                            @foreach($tenants as $tenant)
                                @if($tenant->unit)
                                    <option value="{{ $tenant->user_id }}"
                                        data-unit="{{ $tenant->unit->id }}"
                                        data-lease="{{ $tenant->leases->last()->id ?? '' }}"
                                        data-deposit="{{ $tenant->unit->deposit_amount }}">
                                        {{ $tenant->user?->name }} - {{ $tenant->unit->unit_number }}
                                        (Deposit: Tsh {{ number_format($tenant->unit->deposit_amount, 0) }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount (Tsh)</label>
                        <input type="number" name="amount" id="amount" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Balance (Tsh)</label>
                        <input type="text" name="balance" id="balance" class="form-control" readonly>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="saveBtn" class="btn btn-primary btn-sm text-white" style="background-color:#27CCF5;">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS Libraries --}}
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ====== FIX SELECT2 WIDTH ====== */
.select2-container {
    width: 100% !important;
}
.select2-selection {
    height: 38px !important;
    display: flex !important;
    align-items: center !important;
    border: 1px solid #ced4da !important;
    border-radius: 0.375rem !important;
}
.select2-selection__rendered {
    line-height: 36px !important;
    padding-left: 10px !important;
}
.select2-selection__arrow {
    height: 36px !important;
}
</style>

<script>
$(function(){
    const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));

    // Initialize DataTable
    $('#invoicesTable').DataTable({ pageLength: 10, responsive: true });

    // Initialize Select2
    $('.select2').select2({ dropdownParent: $('#invoiceModal'), width: '100%' });

    // Open modal for adding invoice
    $('#openAddInvoice').click(()=>{
        $('#invoiceForm')[0].reset();
        $('#invoice_id').val('');
        $('#unit_id').val('');
        $('#lease_id').val('');
        $('#balance').val('');
        $('#invoiceModalTitle').html('<i class="bi bi-plus-circle text-info"></i> Add Invoice');
        modal.show();
    });

    // Populate lease_id, unit_id, and calculate balance when tenant changes
    $('#tenant_id').change(function(){
        const option = $(this).find('option:selected');
        $('#unit_id').val(option.data('unit') || '');
        $('#lease_id').val(option.data('lease') || '');
        const deposit = parseFloat(option.data('deposit') || 0);
        const amount = parseFloat($('#amount').val()) || 0;
        $('#balance').val(Math.max(deposit - amount, 0));
    });
 
    // Recalculate balance when amount changes
    $('#amount').on('keyup change', function(){
        const deposit = parseFloat($('#tenant_id option:selected').data('deposit') || 0);
        const amount = parseFloat($(this).val()) || 0;
        $('#balance').val(Math.max(deposit - amount, 0));
    });

    // Edit invoice
    $('.editBtn').click(function(){
        const t = $(this);
        $('#invoice_id').val(t.data('id'));
        $('#amount').val(t.data('amount'));
        $('#due_date').val(t.data('due'));
        $('#balance').val(t.data('balance'));
        $('#invoiceModalTitle').html('<i class="bi bi-pencil-square text-warning"></i> Edit Invoice');
        modal.show();
    });

    // Delete invoice
    $('.deleteBtn').click(function(){
        let id = $(this).data('id');
        Swal.fire({
            title:'Delete Invoice?',
            text:'This will move invoice to deleted list.',
            icon:'warning',
            showCancelButton:true,
            confirmButtonColor:'#d33',
            confirmButtonText:'Yes, Delete'
        }).then(res=>{
            if(res.isConfirmed){
                $.ajax({
                    url:`/landlord/invoices/${id}`,
                    type:'DELETE',
                    headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    success:()=> location.reload(),
                    error:()=> Swal.fire('Error','Failed to delete invoice.','error')
                });
            }
        });
    });

    // Submit invoice form
    $('#invoiceForm').submit(function(e){
        e.preventDefault();
        let id = $('#invoice_id').val();
        let url = id ? `/landlord/invoices/${id}` : '{{ route("landlord.invoices.store") }}';
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'},
            success: function(res){
                Swal.fire('Success','Invoice saved successfully.','success').then(()=> location.reload());
            },
            error: function(xhr){
                console.log(xhr.responseJSON);
                Swal.fire('Error','Failed to save invoice: '+ (xhr.responseJSON?.error || 'Unknown'),'error');
            }
        });
    });
});
</script>

@endsection
