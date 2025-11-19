@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-light text-dark">
            <h6 class="mb-0"><i class="bi bi-gear"></i> SMS & Email Settings</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.settings.sms') }}" method="POST">
                @csrf

                <div class="row">
                    <!-- SMS Settings -->
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">SMS Settings</h6>
                        <div class="mb-3">
                            <label class="form-label">SMS Provider (e.g., Twilio)</label>
                            <input type="text" name="sms_provider" class="form-control" placeholder="Enter SMS Provider">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMS API Key</label>
                            <input type="text" name="sms_key" class="form-control" placeholder="Enter SMS API Key">
                        </div>
                    </div>

                    <!-- Email Settings -->
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Email Settings (SMTP)</h6>
                        <div class="mb-3">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" name="smtp_host" class="form-control" placeholder="Enter SMTP Host">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Port</label>
                            <input type="number" name="smtp_port" class="form-control" placeholder="Enter SMTP Port">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" name="smtp_user" class="form-control" placeholder="Enter SMTP Username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" name="smtp_pass" class="form-control" placeholder="Enter SMTP Password">
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn " style = "background-color:#27CCF5">
                        <i class="bi bi-save"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
