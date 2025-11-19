@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-primary">
        <i class="bi bi-cash-stack"></i> Add Payment
    </h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('payments.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Invoice -->
                    <div class="col-md-6">
                        <label for="invoice_id" class="form-label fw-bold">Select Invoice</label>
                        <select name="invoice_id" id="invoice_id" class="form-select" required>
                            <option value="">-- Select Invoice --</option>
                            @foreach($invoices as $invoice)
                                <option 
                                    value="{{ $invoice->id }}" 
                                    data-amount="{{ $invoice->amount }}">
                                    Invoice #{{ $invoice->id }} - 
                                    {{ $invoice->lease->tenant->name ?? 'No tenant' }} 
                                    | {{ $invoice->lease->unit->property->name ?? '' }}
                                    (Amount: {{ number_format($invoice->amount, 2) }} TZS)
                                </option>
                            @endforeach
                        </select>
                        @error('invoice_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Plan -->
                    <div class="col-md-6">
                        <label for="plan_id" class="form-label fw-bold">Select Plan</label>
                        <select name="plan_id" id="plan_id" class="form-select" required>
                            <option value="">-- Select Plan --</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">
                                    {{ $plan->name }} ({{ $plan->duration }} days)
                                </option>
                            @endforeach
                        </select>
                        @error('plan_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Payment Method -->
                    <div class="col-md-6">
                        <label for="method" class="form-label fw-bold">Payment Method</label>
                        <select name="method" id="method" class="form-select" required>
                            @foreach($methods as $method)
                                <option value="{{ $method }}">{{ ucfirst($method) }}</option>
                            @endforeach
                        </select>
                        @error('method')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Amount (display + hidden) -->
                    <div class="col-md-6">
                        <label for="amount_display" class="form-label fw-bold">Amount</label>
                        <input type="number" step="0.01" id="amount_display" class="form-control" readonly>
                        <input type="hidden" name="amount" id="amount" required>
                        @error('amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Paid At -->
                    <div class="col-md-6">
                        <label for="paid_at" class="form-label fw-bold">Paid At (optional)</label>
                        <input type="date" name="paid_at" class="form-control">
                        @error('paid_at')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary fw-bold">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-success fw-bold">
                        <i class="bi bi-check-circle"></i> Submit Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS ya ku-populate amount --}}
@push('scripts')
<script>
document.getElementById('invoice_id').addEventListener('change', function(){
    let amount = this.options[this.selectedIndex].dataset.amount ?? '';
    document.getElementById('amount').value = amount;          // hidden input (real value)
    document.getElementById('amount_display').value = amount;  // readonly display
});
</script>
@endpush
@endsection
