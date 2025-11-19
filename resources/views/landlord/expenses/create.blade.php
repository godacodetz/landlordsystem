@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h4 class="mb-4 text-primary"><i class="bi bi-wallet2"></i> Add Expense</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.expenses.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Title -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Enter expense title" required>
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Lease (optional) -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Lease (optional)</label>
                        <select name="lease_id" class="form-select">
                            <option value="">-- Select Lease --</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}">
                                    {{ $lease->tenant->name ?? 'N/A' }} - {{ $lease->property->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Amount -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}" placeholder="Enter amount" required>
                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Type -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Type</label>
                        <select name="type" class="form-select">
                            <option value="nyumba" {{ old('type')=='nyumba'?'selected':'' }}>Nyumba</option>
                            <option value="system" {{ old('type')=='system'?'selected':'' }}>System</option>
                        </select>
                        @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
                            <option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>Inactive</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('landlord.expenses.index') }}" class="btn btn-secondary fw-bold">
                        <i class="bi bi-x-circle"></i> Back
                    </a>
                    <button type="submit" class="btn btn-success fw-bold">
                        <i class="bi bi-check-circle"></i> Save Expense
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
