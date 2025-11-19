@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Add Unit for {{ $property->name }}</h6>
            <a href="{{ route('admin.units.index', $property->id) }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="card-body px-3 pt-3">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.units.store', $property->id) }}" method="POST">
                @csrf
                <div class="row g-3">
                    <!-- Unit Number -->
                    <div class="col-md-6">
                        <label class="form-label">Unit Number</label>
                        <input type="text" name="unit_number" class="form-control" value="{{ old('unit_number') }}" required>
                    </div>

                    <!-- Tenant -->
                    <div class="col-md-6">
                        <label class="form-label">Tenant</label>
                        <select name="tenant_id" class="form-select">
                            <option value="">-- Select Tenant --</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                                    {{ $tenant->name }} ({{ $tenant->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Rent Amount -->
                    <div class="col-md-6">
                        <label class="form-label">Rent Amount</label>
                        <input type="number" name="rent_amount" class="form-control" value="{{ old('rent_amount') }}" required>
                    </div>

                    <!-- Deposit Amount -->
                    <div class="col-md-6">
                        <label class="form-label">Deposit Amount</label>
                        <input type="number" name="deposit_amount" class="form-control" value="{{ old('deposit_amount') }}" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="is_occupied" class="form-select" required>
                            <option value="0" {{ old('is_occupied') == 0 ? 'selected' : '' }}>Vacant</option>
                            <option value="1" {{ old('is_occupied') == 1 ? 'selected' : '' }}>Occupied</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Add Unit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
