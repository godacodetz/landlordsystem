@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-file-text"></i> Lease Details
            </h5>
            <div class="d-flex gap-2">
                <a href="{{ route('manager.properties.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                <!-- Trigger Modal -->
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">
                    <i class="bi bi-credit-card"></i> Payments
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Unit:</strong></p>
                    <p>{{ $lease->unit->unit_number ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Tenant:</strong></p>
                    <p>{{ $lease->unit->tenant->user->name ?? 'No tenant' }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Status:</strong></p>
                    <p><span class="badge bg-info text-dark">{{ ucfirst($lease->status) }}</span></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Rent Amount:</strong></p>
                    <p>{{ number_format($lease->unit->rent_amount,2) }} TZS</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Start Date:</strong></p>
                    <p>{{ \Carbon\Carbon::parse($lease->start_date)->format('d-m-Y') }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>End Date:</strong></p>
                    <p>{{ \Carbon\Carbon::parse($lease->end_date)->format('d-m-Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payments Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentModalLabel">
            <i class="bi bi-credit-card"></i> Payments for this Lease
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Example: list of previous payments -->
        @if(isset($lease->payments) && $lease->payments->count())
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lease->payments as $index => $payment)
                        <tr>
                            <td>{{ $index+1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
                            <td>{{ number_format($payment->amount,2) }} TZS</td>
                            <td>{{ ucfirst($payment->method) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">No payments recorded yet.</p>
        @endif

        <hr>

        <!-- Example: form to add new payment -->
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="lease_id" value="{{ $lease->id }}">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="payment_date" class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" id="payment_date" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label for="method" class="form-label">Payment Method</label>
                    <select name="method" id="method" class="form-select" required>
                        <option value="cash">Cash</option>
                        <option value="bank">Bank</option>
                        <option value="mobile">Mobile Money</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Add Payment
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
