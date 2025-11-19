@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h4 class="mb-4 fw-bold text-primary"><i class="bi bi-cash-stack me-2"></i> Add Payment</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cashier.payments.store') }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf
        <div class="row g-3">
            {{-- Tenant --}}
            <div class="col-md-6">
                <label class="form-label">Select Tenant</label>
                <select name="tenant_id" id="tenant_id" class="form-select" required>
                    <option value="">-- Select Tenant --</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->user_id }}">{{ $tenant->user->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Invoice --}}
            <div class="col-md-6">
                <label class="form-label">Select Invoice</label>
                <select name="invoice_id" id="invoice_id" class="form-select" required>
                    <option value="">-- Select Invoice --</option>
                </select>
                <small class="text-muted" id="invoice_info"></small>
            </div>

            {{-- Amount --}}
            <div class="col-md-6">
                <label class="form-label">Amount (TZS)</label>
                <input type="number" name="amount" id="amount" class="form-control" required readonly>
            </div>

            {{-- Payment Method --}}
            <div class="col-md-6">
                <label class="form-label">Payment Method</label>
                <select name="method" id="method" class="form-select" required>
                    <option value="">-- Choose Method --</option>
                    @foreach($paymentMethods as $method)
                        <option value="{{ $method }}">{{ $method }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Submit --}}
        <div class="mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-2"></i> Save Payment
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const tenantSelect = document.getElementById('tenant_id');
const invoiceSelect = document.getElementById('invoice_id');
const amountInput = document.getElementById('amount');
const invoiceInfo = document.getElementById('invoice_info');

tenantSelect.addEventListener('change', function() {
    let tenantId = this.value;
    invoiceSelect.innerHTML = '<option>Loading...</option>';
    amountInput.value = '';
    invoiceInfo.textContent = '';

    if(!tenantId) {
        invoiceSelect.innerHTML = '<option value="">-- Select Invoice --</option>';
        return;
    }

    fetch(`/cashier/tenant/${tenantId}/invoices`)
        .then(res => res.json())
        .then(data => {
            invoiceSelect.innerHTML = '<option value="">-- Select Invoice --</option>';
            data.forEach(inv => {
                invoiceSelect.innerHTML += `<option value="${inv.id}" 
                    data-amount="${inv.amount}" 
                    data-unit="${inv.lease.unit.name}" 
                    data-due="${inv.due_date}">
                    ${inv.reference} - ${inv.lease.unit.name} - Amount: ${inv.amount}
                </option>`;
            });

            if(data.length > 0) {
                invoiceSelect.selectedIndex = 1;
                invoiceSelect.dispatchEvent(new Event('change'));
            }
        });
});

invoiceSelect.addEventListener('change', function() {
    let selectedOption = this.options[this.selectedIndex];
    if(!selectedOption.value) {
        amountInput.value = '';
        invoiceInfo.textContent = '';
        return;
    }

    amountInput.value = selectedOption.getAttribute('data-amount') || '';
    invoiceInfo.textContent = `Unit: ${selectedOption.getAttribute('data-unit')} | Due Date: ${selectedOption.getAttribute('data-due')}`;
});
</script>
@endpush
