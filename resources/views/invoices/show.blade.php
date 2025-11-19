@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h4>Invoice Details</h4>

    <div class="card">
        <div class="card-body">
            <p><strong>Reference:</strong> {{ $invoice->reference }}</p>
            <p><strong>Lease / Tenant:</strong> {{ $invoice->lease->property->name ?? '' }} - {{ $invoice->lease->tenant->name ?? '' }}</p>
            <p><strong>Amount:</strong> {{ number_format($invoice->amount,2) }}</p>
            <p><strong>Paid:</strong> {{ number_format($invoice->paid_amount,2) }}</p>
            <p><strong>Balance:</strong> {{ number_format($invoice->balance,2) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
            <p><strong>Invoice Date:</strong> {{ $invoice->invoice_date }}</p>
            <p><strong>Due Date:</strong> {{ $invoice->due_date }}</p>

            <hr>
            <h5>Payments</h5>
            @if($invoice->payments->count())
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td>{{ number_format($payment->amount,2) }}</td>
                                <td>{{ $payment->method }}</td>
                                <td>{{ $payment->payment_date ?? $payment->paid_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No payments yet.</p>
            @endif

            <a href="{{ route('invoices.index') }}" class="btn btn-light mt-2">Back</a>
        </div>
    </div>
</div>
@endsection
