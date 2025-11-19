@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-dark">
        <i class="bi bi-bar-chart-line"></i> Financial Report</h3>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('landlord.financial.index') }}" class="mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Property</label>
                <select name="property_id" class="form-select">
                    <option value="">All Properties</option>
                    @foreach($properties as $p)
                        <option value="{{ $p->id }}" {{ $property_id == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" value="{{ $location }}" placeholder="Enter location">
            </div>

            <div class="col-md-2">
                <label class="form-label">Month</label>
                <input type="number" name="month" class="form-control" min="1" max="12" value="{{ $month }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Year</label>
                <input type="number" name="year" class="form-control" value="{{ $year }}">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-funnel-fill me-1"></i> Generate
                </button>
            </div>
        </div>
    </form>

    <!-- Summary Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-primary">
                    <h6 class="card-title">Total Income</h6>
                    <h4 class="fw-bold">{{ number_format($income, 2) }} TZS</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-primary">
                    <h6 class="card-title">Total Expenses</h6>
                    <h4 class="fw-bold">{{ number_format($expense, 2) }} TZS</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-primary">
                    <h6 class="card-title">Profit</h6>
                    <h4 class="fw-bold">{{ number_format($profit, 2) }} TZS</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h6 class="mb-0">Transactions</h6>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="bg-light text-secondary text-uppercase small">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Reference</th>
                        
                        <th>Amount</th>
                        <th>Property</th>
                        <th>Tenant</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $i => $t)
                        <tr class="table-row">
                            <td>{{ $i+1 }}</td>
                            <td>{{ $t->paid_at ?? $t->created_at->format('Y-m-d') }}</td>
                            <td><span class="badge bg-primary text-white">{{ ucfirst($t->type ?? 'N/A') }}</span></td>
                            <td>{{ number_format($t->amount ?? 0, 2) }} TZS</td>
                            <td>{{ $t->lease->unit->property->name ?? ($t->property->name ?? 'N/A') }}</td>
                            <td>{{ $t->lease->tenant->name ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                <i class="bi bi-info-circle me-1"></i> No records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- PDF Download -->
    <div class="mt-3 d-flex justify-content-end">
        <a href="{{ route('landlord.financial.pdf', [
                'month'=>$month,
                'year'=>$year,
                'property_id'=>$property_id,
                'location'=>$location
            ]) }}" class="btn btn-primary shadow-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
        </a>
    </div>
</div>

<style>
    .table-row:hover {
        background-color: #f1f5f9;
        cursor: pointer;
        transition: 0.2s;
    }
    .badge {
        font-size: 0.75rem;
        padding: 0.3em 0.6em;
    }
    .card h4, .card h6 {
        margin-bottom: 0;
    }
</style>
@endsection
