@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Create Tenant Invoice</h5>
        </div>
        <div class="card-body">
            {{-- Alerts --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success:</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('landlord.invoices.store') }}" method="POST">
                @csrf

                {{-- row 1: tenant + due date --}}
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="tenant_id" class="form-label fw-bold text-secondary">Select Tenant</label>
                        <select name="tenant_id" id="tenant_id" class="form-select border-primary rounded" required>
                            <option value="">-- Select Tenant --</option>
                            @foreach($units as $unit)
                                @php $lease = $unit->leases->last(); @endphp
                                @if($unit->tenant && $lease)
                                    <option 
                                        value="{{ $unit->tenant->user_id }}" 
                                        data-unit="{{ $unit->id }}"
                                        data-lease="{{ $lease->id }}"
                                        data-deposit="{{ $unit->deposit_amount }}">
                                        {{ $unit->tenant->name }} 
                                        (Unit: {{ $unit->unit_number }}, Rent: {{ number_format($unit->rent_amount, 2) }} TZS)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <small class="text-muted">Tenant lazima awe na lease active kwenye unit</small>
                    </div>

                    <div class="col-md-6">
                        <label for="due_date" class="form-label fw-bold text-secondary">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control border-primary rounded shadow-sm" required>
                    </div>
                </div>

                {{-- row 2: amount + balance --}}
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label for="amount" class="form-label fw-bold text-secondary">Amount</label>
                        <input type="number" name="amount" id="amount" step="0.01" class="form-control border-primary rounded shadow-sm" placeholder="Enter amount" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Balance After Payment</label>
                        <input type="text" class="form-control border-primary rounded shadow-sm" id="balance_display" readonly>
                    </div>
                </div>

                {{-- Hidden Fields --}}
                <input type="hidden" name="unit_id" id="unit_id">
                <input type="hidden" name="lease_id" id="lease_id">
                <input type="hidden" name="payment_type" value="nyumba">
                <input type="hidden" name="status" value="unpaid">
                <input type="hidden" name="balance" id="balance">

                {{-- Submit Button --}}
                <div class="row mt-4">
                    <div class="col-md-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-success fw-bold shadow-sm">
                            <i class="bi bi-check-circle"></i> Create Invoice
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script to populate hidden fields --}}
<script>
const tenantSelect = document.getElementById('tenant_id');
const unitInput = document.getElementById('unit_id');
const leaseInput = document.getElementById('lease_id');
const amountInput = document.getElementById('amount');
const balanceInput = document.getElementById('balance');
const balanceDisplay = document.getElementById('balance_display');

// Populate hidden fields on tenant select
tenantSelect.addEventListener('change', function() {
    const selectedOption = this.selectedOptions[0];
    unitInput.value = selectedOption.dataset.unit || '';
    leaseInput.value = selectedOption.dataset.lease || '';
    balanceInput.value = '';
    balanceDisplay.value = '';
});

// Dynamically calculate balance
amountInput.addEventListener('input', function() {
    const selectedOption = tenantSelect.selectedOptions[0];
    const deposit = parseFloat(selectedOption.dataset.deposit || 0);
    const amount = parseFloat(this.value || 0);
    const balance = (deposit_amount - amount).toFixed(2);
    balanceInput.value = balance;
    balanceDisplay.value = balance;
});
</script>
@endsection
