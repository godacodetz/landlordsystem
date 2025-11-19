@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h4>Create Invoice</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="lease_id" class="form-label">Lease / Tenant</label>
                    <select name="lease_id" class="form-select" required>
                        <option value="">-- Select Lease --</option>
                        @foreach($leases as $lease)
                            <option value="{{ $lease->id }}">
                                {{ $lease->property->name ?? '' }} - {{ $lease->tenant->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('lease_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" step="0.01" required>
                    @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="invoice_date" class="form-label">Invoice Date</label>
                    <input type="date" name="invoice_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" class="form-select" required>
                        <option value="nyumba">Nyumba</option>
                        <option value="system">System</option>
                    </select>
                </div>

                <button class="btn btn-primary">Create Invoice</button>
                <a href="{{ route('invoices.index') }}" class="btn btn-light">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
