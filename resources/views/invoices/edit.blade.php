@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h4>Edit Invoice</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('invoices.update', $invoice) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="lease_id" class="form-label">Lease / Tenant</label>
                    <select name="lease_id" class="form-select" required>
                        @foreach($leases as $lease)
                            <option value="{{ $lease->id }}" @if($invoice->lease_id==$lease->id) selected @endif>
                                {{ $lease->property->name ?? '' }} - {{ $lease->tenant->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" value="{{ $invoice->amount }}" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label for="invoice_date" class="form-label">Invoice Date</label>
                    <input type="date" name="invoice_date" class="form-control" value="{{ $invoice->invoice_date }}" required>
                </div>

                <div class="mb-3">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ $invoice->due_date }}" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" @if($invoice->status=='active') selected @endif>Active</option>
                        <option value="inactive" @if($invoice->status=='inactive') selected @endif>Inactive</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" class="form-select" required>
                        <option value="nyumba" @if($invoice->type=='nyumba') selected @endif>Nyumba</option>
                        <option value="system" @if($invoice->type=='system') selected @endif>System</option>
                    </select>
                </div>

                <button class="btn btn-primary">Update Invoice</button>
                <a href="{{ route('invoices.index') }}" class="btn btn-light">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
