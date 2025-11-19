@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-dark"><i class="bi bi-building"></i> Properties Report</h3>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('manager.reports.properties') }}" class="mb-3">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Property Name</label>
                <input type="text" name="name" class="form-control" value="{{ $name ?? '' }}" placeholder="Search by property name">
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
        <a href="{{ route('manager.reports.properties.pdf', ['name'=>$name ?? '']) }}" target="_blank" class="btn btn-outline-danger btn-sm me-1">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('manager.reports.properties.csv', ['name'=>$name ?? '']) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
        </a>
    </div>

    @if(!empty($name))
        <p><strong>Filtered by Name:</strong> {{ $name }}</p>
    @endif

    {{-- Properties Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 small">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Tenants</th>
                        <th>Free Units</th>
                        <th>Units in Maintenance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $i => $p)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->location ?? 'N/A' }}</td>
                            <td>{{ $p->tenants_count ?? 0 }}</td>
                            <td>{{ $p->units->where('tenant_id', null)->count() ?? 0 }}</td>
                           <td>{{ $p->units->where('status', 'maintenance')->count() ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                <i class="bi bi-info-circle me-1"></i>No records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-2"><strong>Total Properties:</strong> {{ $properties->count() }}</p>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
