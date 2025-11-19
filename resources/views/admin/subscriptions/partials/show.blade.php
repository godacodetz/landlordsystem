<div class="row text-start">
    <div class="col-md-6">
        <p><strong>Landlord:</strong> {{ $subscription->landlord->name ?? 'N/A' }}</p>
        <p><strong>Property:</strong> {{ $subscription->property->name ?? 'N/A' }}</p>
        <p><strong>Amount:</strong> Tsh {{ number_format($subscription->amount, 2) }}</p>
    </div>
    <div class="col-md-6">
        <p><strong>Method:</strong> {{ ucfirst($subscription->method) }}</p>
        <p><strong>Date:</strong> {{ $subscription->created_at->format('d M Y') }}</p>
        <p><strong>Status:</strong> {{ $subscription->status ?? 'N/A' }}</p>
    </div>
</div>
