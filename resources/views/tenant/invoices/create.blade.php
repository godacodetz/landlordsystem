@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <div class="card shadow-sm rounded-3">
        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
            <i class="fas fa-file-invoice me-2"></i> Create New Invoice
        </div>
        <div class="card-body" style="max-height: 80vh; overflow-y: auto;">

            {{-- Error messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Invoice create form --}}
            <form action="{{ route('tenant.invoices.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    {{-- Lease --}}
                    <div class="col-md-6">
                        <label for="lease_id" class="form-label fw-bold">Lease</label>
                        <select name="lease_id" id="lease_id" class="form-select" required>
                            <option value="">-- Select Lease --</option>
                            @foreach ($leases as $lease)
                                <option value="{{ $lease->id }}">
                                    {{ $lease->unit->name }} - {{ $lease->unit->property->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Amount --}}
                    <div class="col-md-6">
                        <label for="amount" class="form-label fw-bold">Amount (TZS)</label>
                        <div class="input-group">
                            <span class="input-group-text">Tsh</span>
                            <input type="number" name="amount" id="amount" class="form-control" step="1" placeholder="Invoice amount" required>
                        </div>
                        <div class="form-text">Total invoice amount.</div>
                    </div>

                    {{-- Paid Amount --}}
                    <div class="col-md-6">
                        <label for="paid_amount" class="form-label fw-bold">Paid Amount (TZS)</label>
                        <div class="input-group">
                            <span class="input-group-text">Tsh</span>
                            <input type="number" name="paid_amount" id="paid_amount" class="form-control" step="1" placeholder="Amount already paid" required>
                        </div>
                    </div>

                    {{-- Balance --}}
                    <div class="col-md-6">
                        <label for="balance" class="form-label fw-bold">Balance (TZS)</label>
                        <div class="input-group">
                            <span class="input-group-text">Tsh</span>
                            <input type="number" name="balance" id="balance" class="form-control" step="1" placeholder="Remaining balance" readonly>
                        </div>
                        <div class="form-text">Balance = Amount - Paid Amount</div>
                    </div>

                    {{-- Due Date --}}
                    <div class="col-md-6">
                        <label for="due_date" class="form-label fw-bold">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control" required>
                    </div>

                    {{-- Notes --}}
                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Optional notes about this invoice..."></textarea>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success shadow-sm">
                        <i class="fas fa-save me-1"></i> Save Invoice
                    </button>
                    <a href="{{ route('tenant.invoices.index') }}" class="btn btn-secondary shadow-sm">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Auto-calculate balance --}}
<script>
    const amountInput = document.getElementById('amount');
    const paidInput = document.getElementById('paid_amount');
    const balanceInput = document.getElementById('balance');

    function updateBalance() {
        const amount = parseFloat(amountInput.value) || 0;
        const paid = parseFloat(paidInput.value) || 0;
        balanceInput.value = amount - paid;
    }

    amountInput.addEventListener('input', updateBalance);
    paidInput.addEventListener('input', updateBalance);
</script>
@endsection
