@extends('layouts.app')

@section('content')
{{-- Bootstrap & Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

{{-- Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-receipt"></i> Invoices</h6>
            <div>
                <a href="{{ route('cashier.invoices.export', 'csv') }}" class="btn btn-outline-primary btn-sm me-2">
                    <i class="bi bi-file-earmark-spreadsheet fs-5"></i> CSV
                </a>
                <a href="{{ route('cashier.invoices.export', 'pdf') }}" class="btn btn-outline-danger btn-sm me-2">
                    <i class="bi bi-file-pdf fs-5"></i> PDF
                </a>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                    <i class="bi bi-plus-circle"></i> Create Invoice
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive p-2">
                <table id="invoicesTable" class="table table-hover align-middle mb-0" style="font-size:.875rem;">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>#</th>
                            <th>Tenant</th>
                            <th>Reference</th>
                            <th>Amount</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Invoice Date</th>
                            <th>Due Date</th>
                            <th>Payment Type</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $invoice->tenant->user->name ?? '' }}</td>
                            <td>{{ $invoice->reference }}</td>
                            <td>{{ number_format($invoice->amount,2) }}</td>
                            <td>{{ number_format($invoice->balance,2) }}</td>
                            <td>
                                <span class="badge bg-{{ $invoice->status=='paid'?'success':($invoice->status=='unpaid'?'danger':'warning') }}">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M, Y') }}</td>
                            <td>{{ ucfirst($invoice->payment_type) }}</td>
                            <td class="text-center">
                                <a href="{{ route('cashier.invoices.show', $invoice) }}" class="btn btn-white btn-sm py-0 px-1 fs-5" title="View">
                                    <i class="bi bi-eye fs-6"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="10" class="text-center">No invoices found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Create Invoice --}}
<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="createInvoiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <form action="{{ route('cashier.invoices.store') }}" method="POST" class="modal-content rounded-4">
            @csrf

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createInvoiceLabel">
                    <i class="bi bi-plus-circle"></i> Create Tenant Invoice
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-4">
                {{-- Select Tenant --}}
                <div class="mb-3">
                    <label for="tenant_id" class="form-label fw-semibold text-secondary">Select Tenant</label>
                    <select name="tenant_id" id="tenant_id" class="form-select border-primary rounded" required>
                        <option value="">-- Select Tenant --</option>
                        @foreach($units as $unit)
                            @php $lease = $unit->leases->last(); @endphp
                            @if($unit->tenant && $lease)
                                <option 
                                    value="{{ $unit->tenant->id }}" 
                                    data-unit="{{ $unit->id }}"
                                    data-lease="{{ $lease->id }}"
                                    data-deposit="{{ $unit->deposit_amount ?? 0 }}">
                                    {{ $unit->tenant->user->name }} - {{ $unit->unit_number }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                {{-- Due Date --}}
                <div class="mb-3">
                    <label for="due_date" class="form-label fw-semibold text-secondary">Due Date</label>
                    <input type="date" name="due_date" id="due_date" class="form-control border-primary rounded" required>
                </div>

                {{-- Amount --}}
                <div class="mb-3">
                    <label for="amount" class="form-label fw-semibold text-secondary">Amount</label>
                    <input type="number" name="amount" id="amount" step="1" class="form-control border-primary rounded" placeholder="Enter amount" required>
                </div>

                {{-- Balance Display --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Balance After Payment</label>
                    <input type="text" id="balance_display" class="form-control border-primary rounded bg-light" readonly>
                </div>

                {{-- Hidden Fields --}}
                <input type="hidden" name="unit_id" id="unit_id">
                <input type="hidden" name="lease_id" id="lease_id">
                <input type="hidden" name="payment_type" value="nyumba">
                <input type="hidden" name="status" value="unpaid">
                <input type="hidden" name="balance" id="balance">
            </div>

            <div class="modal-footer bg-light">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Create Invoice
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>


<script>
$(document).ready(function() {
    // DataTable
    $('#invoicesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        lengthMenu: [5,10,25,50],
        pageLength: 10,
        pagingType:"full_numbers",
        language: { paginate: { first: "<<", last: ">>", next: ">", previous: "<" } }
    });

    // Select2
    $('#tenant_id').select2({
        dropdownParent: $('#createInvoiceModal'),
        width:'100%',
        placeholder:"-- Select Tenant --"
    });

    // Function to populate hidden fields and auto-fill amount/balance
    function updateHiddenFields() {
        const selected = $('#tenant_id').find(':selected');
        const deposit = parseFloat(selected.data('deposit') || 0);
        const amount = parseFloat($('#amount').val() || deposit);

        $('#amount').val(amount.toFixed(2));

        const balance = Math.max(deposit - amount,0).toFixed(2);
        $('#balance').val(balance);
        $('#balance_display').val(balance);

        $('#unit_id').val(selected.data('unit') || '');
        $('#lease_id').val(selected.data('lease') || '');
    }

    // On tenant change
    $('#tenant_id').on('change', function() {
        updateHiddenFields();
    });

    // On amount change
    $('#amount').on('input', function() {
        const selected = $('#tenant_id').find(':selected');
        const deposit = parseFloat(selected.data('deposit') || 0);
        const amount = parseFloat($(this).val() || 0);
        const balance = Math.max(deposit - amount,0).toFixed(2);
        $('#balance').val(balance);
        $('#balance_display').val(balance);
    });
});
</script>
@endsection
