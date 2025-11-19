@extends('layouts.landlord')

@section('title', 'Settings')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-4">
    <h2 class="mb-4">Settings</h2>

    {{-- Tabs navigation --}}
    <ul class="nav nav-tabs" id="settingsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment" type="button" role="tab">Payment Gateways</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="sms-email-tab" data-bs-toggle="tab" data-bs-target="#sms-email" type="button" role="tab">SMS & Email</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="storage-tab" data-bs-toggle="tab" data-bs-target="#storage" type="button" role="tab">Storage</button>
        </li>
    </ul>

    {{-- Tabs content --}}
    <div class="tab-content mt-3" id="settingsTabContent">

        {{-- Payment Gateways --}}
        <div class="tab-pane fade show active" id="payment" role="tabpanel">
            <form action="{{ route('landlord.settings.updatePayment') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="default_gateway" class="form-label">Default Gateway</label>
                    <select name="default_gateway" id="default_gateway" class="form-select">
                        <option value="mpesa" {{ ($settings->payment_gateway ?? '') === 'mpesa' ? 'selected' : '' }}>Mpesa</option>
                        <option value="paypal" {{ ($settings->payment_gateway ?? '') === 'paypal' ? 'selected' : '' }}>Paypal</option>
                        <option value="stripe" {{ ($settings->payment_gateway ?? '') === 'stripe' ? 'selected' : '' }}>Stripe</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="mpesa_key" class="form-label">Mpesa Key</label>
                    <input type="text" name="mpesa_key" id="mpesa_key" value="{{ $settings->payment_config['mpesa_key'] ?? '' }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="paypal_key" class="form-label">Paypal Key</label>
                    <input type="text" name="paypal_key" id="paypal_key" value="{{ $settings->payment_config['paypal_key'] ?? '' }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="stripe_key" class="form-label">Stripe Key</label>
                    <input type="text" name="stripe_key" id="stripe_key" value="{{ $settings->payment_config['stripe_key'] ?? '' }}" class="form-control">
                </div>
                <button class="btn btn-primary">Save Payment Settings</button>
            </form>
        </div>

        {{-- SMS & Email --}}
        <div class="tab-pane fade" id="sms-email" role="tabpanel">
            <form action="{{ route('landlord.settings.updateSmsEmail') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="sms_provider" class="form-label">SMS Provider</label>
                    <input type="text" name="sms_provider" id="sms_provider" value="{{ $settings->sms_provider ?? '' }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="email_provider" class="form-label">Email Provider</label>
                    <input type="text" name="email_provider" id="email_provider" value="{{ $settings->email_provider ?? '' }}" class="form-control">
                </div>
                <button class="btn btn-primary">Save SMS & Email Settings</button>
            </form>
        </div>

        {{-- Storage --}}
        <div class="tab-pane fade" id="storage" role="tabpanel">
            <form action="{{ route('landlord.settings.updateStorage') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="storage_disk" class="form-label">Storage Disk</label>
                    <input type="text" name="storage_disk" id="storage_disk" value="{{ $settings->storage_disk ?? '' }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="storage_config" class="form-label">Storage Config (JSON)</label>
                    <textarea name="storage_config" id="storage_config" class="form-control" rows="5">{{ json_encode($settings->storage_config ?? [], JSON_PRETTY_PRINT) }}</textarea>
                </div>
                <button class="btn btn-primary">Save Storage Settings</button>
            </form>
        </div>

    </div>
</div>
@endsection
