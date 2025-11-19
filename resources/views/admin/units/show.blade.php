@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-gradient-dark text-white">
            <h6>Subscription Details</h6>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $subscription->id }}</p>
            <p><strong>Landlord:</strong> {{ $subscription->invoice->landlord->name ?? 'N/A' }}</p>
            <p><strong>Invoice #:</strong> {{ $subscription->invoice->id ?? 'N/A' }}</p>
            <p><strong>Amount Paid:</strong> Tsh {{ number_format($subscription->amount, 2) }}</p>
            <p><strong>Balance:</strong> 
                @if($subscription->invoice)
                    Tsh {{ number_format(($subscription->invoice->total - $subscription->invoice->payments->sum('amount')), 2) }}
                @else
                    N/A
                @endif
            </p>
            <p><strong>Status:</strong> {{ ucfirst($subscription->invoice->status ?? 'N/A') }}</p>
            <p><strong>Method:</strong> {{ ucfirst($subscription->method) }}</p>
            <p><strong>Date:</strong> {{ $subscription->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>
</div>
@endsection
