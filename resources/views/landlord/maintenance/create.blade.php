@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h4 class="mb-4 text-primary"><i class="bi bi-tools"></i> Add Maintenance Request</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.maintenance.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Property -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Property</label>
                        <select name="property_id" class="form-select" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lease -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Lease</label>
                        <select name="lease_id" class="form-select" required>
                            <option value="">-- Select Lease --</option>
                            @foreach($properties as $property)
                                @foreach($property->leases as $lease)
                                    <option value="{{ $lease->id }}">
                                        {{ $property->name }} - Tenant: {{ $lease->tenant->name ?? 'N/A' }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    <!-- Title -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter maintenance title" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <!-- Cost -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Cost (TZS)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter cost if applicable">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('landlord.maintenance.index') }}" class="btn btn-secondary fw-bold">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-success fw-bold">
                        <i class="bi bi-check-circle"></i> Save Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
