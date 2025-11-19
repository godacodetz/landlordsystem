@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light text-dark">
            <h6><i class="bi bi-gear"></i> Payment Gateways Settings</h6>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.settings.payment') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Default Gateway -->
                    <div class="col-md-6">
                        <label class="form-label">Default Gateway</label>
                        <select name="default_gateway" class="form-select">
                            <option value="mpesa">M-Pesa</option>
                            <option value="tigopesa">TigoPesa</option>
                            <option value="paypal">PayPal</option>
                            <option value="stripe">Stripe</option>
                        </select>
                    </div>

                    <!-- M-Pesa API Key -->
                    <div class="col-md-6">
                        <label class="form-label">M-Pesa API Key</label>
                        <input type="text" name="mpesa_key" class="form-control" placeholder="Enter M-Pesa API Key">
                    </div>

                    <!-- PayPal Client ID -->
                    <div class="col-md-6">
                        <label class="form-label">PayPal Client ID</label>
                        <input type="text" name="paypal_client" class="form-control" placeholder="Enter PayPal Client ID">
                    </div>

                    <!-- Stripe Key (mfano) -->
                    <div class="col-md-6">
                        <label class="form-label">Stripe Secret Key</label>
                        <input type="text" name="stripe_key" class="form-control" placeholder="Enter Stripe Secret Key">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
