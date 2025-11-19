@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-gradient-info text-white">
                    <h5 class="mb-0">SMS & Email Settings</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('landlord.settings.updateSmsEmail') }}" method="POST">
                        @csrf
                        @method('POST')

                        <!-- SMS Provider -->
                        <div class="mb-3">
                            <label for="sms_provider" class="form-label">SMS Provider</label>
                            <input type="text" name="sms_provider" id="sms_provider"
                                   class="form-control"
                                   value="{{ old('sms_provider', $settings->sms_provider ?? '') }}"
                                   placeholder="e.g. Twilio, Nexmo, Africa's Talking">
                        </div>

                        <div class="mb-3">
                            <label for="sms_config" class="form-label">SMS Config (JSON)</label>
                            <textarea name="sms_config" id="sms_config" rows="3"
                                      class="form-control"
                                      placeholder='{"api_key":"xxxx", "sender_id":"xxx"}'>{{ old('sms_config', json_encode($settings->sms_config ?? [])) }}</textarea>
                        </div>

                        <!-- Email Provider -->
                        <div class="mb-3">
                            <label for="email_provider" class="form-label">Email Provider</label>
                            <input type="text" name="email_provider" id="email_provider"
                                   class="form-control"
                                   value="{{ old('email_provider', $settings->email_provider ?? '') }}"
                                   placeholder="e.g. SMTP, SendGrid, Mailgun">
                        </div>

                        <div class="mb-3">
                            <label for="email_config" class="form-label">Email Config (JSON)</label>
                            <textarea name="email_config" id="email_config" rows="3"
                                      class="form-control"
                                      placeholder='{"host":"smtp.mail.com", "port":587, "username":"...", "password":"..."}'>{{ old('email_config', json_encode($settings->email_config ?? [])) }}</textarea>
                        </div>

                        <button type="submit" class="btn bg-gradient-info">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
s