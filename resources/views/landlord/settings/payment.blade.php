@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h4>Payment Settings</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('landlord.settings.payment.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="default_gateway" class="form-label">Default Gateway</label>
            <select name="default_gateway" id="default_gateway" class="form-control">
                <option value="mpesa"  {{ $settings?->payment_gateway == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                <option value="paypal" {{ $settings?->payment_gateway == 'paypal' ? 'selected' : '' }}>PayPal</option>
                <option value="stripe" {{ $settings?->payment_gateway == 'stripe' ? 'selected' : '' }}>Stripe</option>
            </select>
        </div>

        <div class="mb-3">
            <label>M-Pesa Key</label>
            <input type="text" name="mpesa_key" class="form-control" value="{{ $settings?->payment_config['mpesa_key'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label>PayPal Key</label>
            <input type="text" name="paypal_key" class="form-control" value="{{ $settings?->payment_config['paypal_key'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Stripe Key</label>
            <input type="text" name="stripe_key" class="form-control" value="{{ $settings?->payment_config['stripe_key'] ?? '' }}">
        </div>

        <button type="submit" class="btn btn-success">Save Settings</button>
    </form>
</div>
@endsection
