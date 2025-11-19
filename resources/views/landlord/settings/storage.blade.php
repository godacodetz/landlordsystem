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
                <div class="card-header bg-gradient-dark text-white">
                    <h5 class="mb-0">File Storage Settings</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('landlord.settings.updateStorage') }}" method="POST">
                        @csrf
                        @method('POST')

                        <!-- Storage Disk -->
                        <div class="mb-3">
                            <label for="storage_disk" class="form-label">Default Storage</label>
                            <select name="storage_disk" id="storage_disk" class="form-select">
                                <option value="local" {{ old('storage_disk', $settings->storage_disk ?? '') == 'local' ? 'selected' : '' }}>Local</option>
                                <option value="s3" {{ old('storage_disk', $settings->storage_disk ?? '') == 's3' ? 'selected' : '' }}>Amazon S3</option>
                                <option value="gcs" {{ old('storage_disk', $settings->storage_disk ?? '') == 'gcs' ? 'selected' : '' }}>Google Cloud Storage</option>
                                <option value="dropbox" {{ old('storage_disk', $settings->storage_disk ?? '') == 'dropbox' ? 'selected' : '' }}>Dropbox</option>
                            </select>
                        </div>

                        <!-- Storage Config -->
                        <div class="mb-3">
                            <label for="storage_config" class="form-label">Storage Config (JSON)</label>
                            <textarea name="storage_config" id="storage_config" rows="5"
                                      class="form-control"
                                      placeholder='{"key":"xxx","secret":"xxx","bucket":"xxx","region":"xxx"}'>{{ old('storage_config', json_encode($settings->storage_config ?? [])) }}</textarea>
                        </div>

                        <button type="submit" class="btn bg-gradient-dark">Save Storage Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
