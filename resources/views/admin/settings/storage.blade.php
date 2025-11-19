@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-gradient-dark text-white">
            <h6>File Storage Settings</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.settings.storage') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Default Disk</label>
                    <select name="storage_disk" class="form-control">
                        <option value="local">Local</option>
                        <option value="s3">Amazon S3</option>
                        <option value="digitalocean">DigitalOcean Spaces</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Access Key</label>
                    <input type="text" name="storage_key" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Secret</label>
                    <input type="password" name="storage_secret" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Bucket</label>
                    <input type="text" name="storage_bucket" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Save Settings</button>
            </form>
        </div>
    </div>
</div>
@endsection
