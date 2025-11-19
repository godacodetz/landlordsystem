@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-dark"><i class="bi bi-bar-chart-line"></i> Financial Report</h3>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('manager.reports.financial') }}" class="mb-4">
        <div class="row g-3">
            <div class="col-md-3">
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
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
            </div>
        </div>
    </form>

    {{-- Summary Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-primary">
                    <h6 class="card-title">Total Income</h6>
                    <h4 class="fw-bold">{{ number_format($income,2) }} TZS</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-primary">
                    <h6 class="card-title">Total Expenses</h6>
                    <h4 class="fw-bold">{{ number_format($expense,2) }} TZS</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-primary">
                    <h6 class="card-title">Profit</h6>
                    <h4 class="fw-bold">{{ number_format($profit,2) }} TZS</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Table + Export Links --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Payments</h6>

            <div class="d-flex gap-2">
                @php
                    $filterLabel = 'All';
                    if($propertyId) {
                        $propertyName = $properties->firstWhere('id', $propertyId)->name ?? 'N/A';
                        $filterLabel = $propertyName;
                    }
                    $filterLabel .= ' | ' . ($month ?? 'All Months') . '/' . ($year ?? 'All Years');
                @endphp

                <a href="{{ route('manager.reports.financial.pdf', [
                    'month' => request()->get('month', $month),
                    'year' => request()->get('year', $year),
                    'property_id' => request()->get('property_id', $propertyId)
                ]) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                </a>

                <a href="{{ route('manager.reports.financial.csv', [
                    'month' => request()->get('month', $month),
                    'year' => request()->get('year', $year),
                    'property_id' => request()->get('property_id', $propertyId)
                ]) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
                </a>
            </div>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 small">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($payments as $i => $p)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $p->paid_at }}</td>
                        <td>{{ $p->invoice->reference ?? 'N/A' }}</td>
                        <td>{{ number_format($p->amount,2) }} TZS</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">
                            <i class="bi bi-info-circle me-1"></i>No records
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
