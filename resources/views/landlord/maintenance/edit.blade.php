@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h4 class="mb-4 text-primary"><i class="bi bi-pencil-square"></i> Edit Maintenance Report</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.maintenance.update', $report->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Property -->
                    <div class="col-md-6">
                        <label for="property_id" class="form-label fw-bold">Property</label>
                        <select name="property_id" id="property_id" class="form-select">
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ $report->property_id == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lease -->
                    <div class="col-md-6">
                        <label for="lease_id" class="form-label fw-bold">Lease</label>
                        <select name="lease_id" id="lease_id" class="form-select">
                            @foreach($properties as $property)
                                @foreach($property->leases as $lease)
                                    <option value="{{ $lease->id }}" 
                                        {{ $report->lease_id == $lease->id ? 'selected' : '' }}>
                                        {{ $property->name }} - Tenant: {{ $lease->tenant->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    <!-- Title -->
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-bold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" 
                               value="{{ $report->title }}" placeholder="Enter maintenance title" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-3">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="pending" {{ $report->status=='pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $report->status=='in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $report->status=='completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <!-- Cost -->
                    <div class="col-md-3">
                        <label for="cost" class="form-label fw-bold">Cost (TZS)</label>
                        <input type="number" step="0.01" name="cost" id="cost" class="form-control" 
                               value="{{ $report->amount }}" placeholder="Enter cost if applicable">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('landlord.maintenance.index') }}" class="btn btn-secondary fw-bold">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-success fw-bold">
                        <i class="bi bi-check-circle"></i> Update Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
