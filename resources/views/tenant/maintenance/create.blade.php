@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <div class="card shadow-sm rounded-3">
        {{-- Header --}}
        <div class="card-header bg-primary text-white">
            <div class="row align-items-center">
                <div class="col-md-6 d-flex align-items-center">
                    <i class="material-icons me-2">build_circle</i>
                    <span class="fw-bold">Submit Maintenance Request</span>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <a href="{{ route('tenant.maintenance.index') }}" class="btn btn-light btn-sm">
                        <i class="material-icons me-1">arrow_back</i> Back to Requests
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body" style="max-height: 80vh; overflow-y: auto;">
            {{-- Error messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>There were some problems with your input:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tenant.maintenance.store') }}" method="POST">
                @csrf

                {{-- Grid container --}}
                <div class="row g-3">
                    {{-- Lease --}}
                    <div class="col-md-6">
                        <label for="lease_id" class="form-label fw-bold">Select Lease <span class="text-danger">*</span></label>
                        <select name="lease_id" id="lease_id" class="form-select form-select-sm" required>
                            <option value="">-- Select Lease --</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}">
                                    {{ $lease->property->name ?? 'Lease #'.$lease->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Priority --}}
                    <div class="col-md-6">
                        <label for="priority" class="form-label fw-bold">Priority <span class="text-danger">*</span></label>
                        <select name="priority" id="priority" class="form-select form-select-sm" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    {{-- Title --}}
                    <div class="col-12">
                        <label for="title" class="form-label fw-bold">Request Title <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="material-icons">title</i></span>
                            <input type="text" name="title" id="title" class="form-control"
                                placeholder="e.g. Broken window or Leaking faucet" required>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="material-icons">description</i></span>
                            <textarea name="description" id="description" rows="5" class="form-control"
                                placeholder="Describe the issue in detail, including location and any relevant information..."
                                required></textarea>
                        </div>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm shadow-sm">
                        <i class="material-icons me-1">send</i> Submit
                    </button>
                    <a href="{{ route('tenant.maintenance.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Character Counter Script --}}
<script>
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');

    description.addEventListener('input', () => {
        const length = description.value.length;
        charCount.textContent = length;
        if(length > 500) {
            charCount.classList.add('text-danger', 'fw-bold');
        } else {
            charCount.classList.remove('text-danger', 'fw-bold');
        }
    });
</script>
@endsection
