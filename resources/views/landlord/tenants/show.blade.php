@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <h4 class="mb-3 text-primary"><i class="bi bi-person-lines-fill me-1"></i> Tenant Details: {{ $tenant->user->name }}</h4>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p><strong>Phone:</strong> {{ $tenant->user->phone ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $tenant->user->email ?? '-' }}</p>
                    <p><strong>Property:</strong> {{ $tenant->property->name ?? 'HUjampangia Nyumba' }}</p>
                    <p><strong>Location:</strong> {{ $tenant->property->location ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p><strong>Contract:</strong> 
                        @if($tenant->lease)
                            {{ $tenant->lease->contract_start?->format('d M, Y') ?? '-' }} - 
                            {{ $tenant->lease->contract_end?->format('d M, Y') ?? '-' }}
                        @else
                            <span class="text-muted">Hana Mkataba/Umeisha.</span>
                        @endif
                    </p>
                    <p><strong>Balance:</strong> {{ number_format($tenant->lease->balance ?? 0) }} TZS</p>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mb-3"><i class="bi bi-cash-stack me-1"></i> Payments</h5>
    <div class="card shadow-sm mb-3">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Control Number</th>
                        <th>Amount (TZS)</th>
                        <th>Method</th>
                        <th>Due Date</th>
                        <th>Days Left</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenant->payments as $key => $payment)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $payment->control_number }}</td>
                            <td>{{ number_format($payment->amount) }}</td>
                            <td>{{ $payment->method }}</td>
                            <td>{{ $payment->due_date?->format('d M, Y') ?? '-' }}</td>
                            <td>
                                @if($payment->due_date)
                                    {{ now()->diffInDays($payment->due_date, false) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $payment->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <a href="{{ route('landlord.tenants.index') }}" class="btn btn-secondary fw-bold">
            <i class="bi bi-arrow-left-circle me-1 fs-4" title ="Back"></i> 
        </a>
    </div>
</div>
@endsection
