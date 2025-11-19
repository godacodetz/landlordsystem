@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="fas fa-money-bill-wave me-1"></i> Payments of {{ $tenant->user->name }}
            </h6>
            <a href="{{ route('manager.tenants.show', $tenant->user_id) }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card-body">

            {{-- Search Input --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="paymentSearch" class="form-control form-control-sm" placeholder="🔍 Search by amount, status or date...">
                </div>
            </div>

            @if($payments->count())
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0 small" id="paymentsTable">
                    <thead class="table-light text-secondary text-uppercase">
                        <tr>
                            <th>#</th>
                            <th>Amount (TZS)</th>
                            <th>Status</th>
                            <th>Date Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="payment-amount">{{ number_format($payment->amount, 0) }}</td>
                            <td class="payment-status">
                                <span class="badge {{ $payment->status == 'paid' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="payment-date">{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-info text-center py-4">
                <i class="fas fa-info-circle me-2"></i>No payments found.
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Search Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('paymentSearch');
    const rows = document.querySelectorAll('#paymentsTable tbody tr');

    searchInput.addEventListener('keyup', function () {
        const term = this.value.toLowerCase();
        rows.forEach(row => {
            const amount = row.querySelector('.payment-amount')?.textContent.toLowerCase() || '';
            const status = row.querySelector('.payment-status')?.textContent.toLowerCase() || '';
            const date = row.querySelector('.payment-date')?.textContent.toLowerCase() || '';
            if (amount.includes(term) || status.includes(term) || date.includes(term)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endsection
