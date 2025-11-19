@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-dark"><i class="bi bi-people"></i> Tenants Report</h3>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('manager.reports.tenants') }}" class="mb-3">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Property</label>
                <select name="property_id" class="form-select">
                    <option value="">All Properties</option>
                    @foreach($properties as $p)
                        <option value="{{ $p->id }}" {{ ($propertyId ?? '') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
            </div>
        </div>
    </form>

    {{-- Export Links --}}
    <div class="mb-3 text-end">
        <strong>Export:</strong>
        <a href="{{ route('manager.reports.tenants.pdf', ['property_id'=>$propertyId ?? '']) }}" target="_blank" class="btn btn-outline-danger btn-sm me-1">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('manager.reports.tenants.csv', ['property_id'=>$propertyId ?? '']) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
        </a>
    </div>

    {{-- Tenants Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 small">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Property</th>
                         <th>Unit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $i => $tenant)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $tenant->user->name ?? 'N/A' }}</td>
                            <td>{{ $tenant->user->phone ?? 'N/A' }}</td>
                             <td>{{ $tenant->user->email ?? 'N/A' }}</td>
                            <td>{{ $tenant->property->name ?? 'N/A' }}</td>
                            <td>{{ $tenant->unit->unit_number ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                <i class="bi bi-info-circle me-1"></i>No tenants found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-2"><strong>Total Tenants:</strong> {{ $tenants->count() }}</p>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
