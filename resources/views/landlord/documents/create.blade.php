@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-primary">
        <i class="bi bi-file-earmark-arrow-up fs-5"></i> Upload Document
    </h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Success & Error Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-gray alert-dismissible fade show text-danger" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('landlord.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <!-- Title -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter document name" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Property -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Property</label>
                        <select name="property_id" id="property_id" class="form-select" required>
                            <option value="">-- Choose Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Tenant (Optional) -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tenant (Optional)</label>
                        <select name="tenant_id" id="tenant_id" class="form-select">
                            <option value="">-- Choose Tenant --</option>
                            @foreach($properties as $property)
                                @foreach($property->leases as $lease)
                                    <option value="{{ $lease->tenant->user_id ?? '' }}" {{ old('tenant_id') == ($lease->tenant->id ?? '') ? 'selected' : '' }}>
                                        {{ $lease->tenant->name ?? 'N/A' }} ({{ $property->name }})
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Select tenant if the document is tenant-specific. Otherwise leave blank.</small>
                    </div>

                    <!-- File -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">File</label>
                        <input type="file" name="file" class="form-control" required>
                        @error('file')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <small class="form-text text-muted">Accepted: pdf, doc, docx, png, jpg, jpeg. Max 5MB.</small>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('landlord.documents.index') }}" class="btn btn-secondary d-flex align-items-center justify-content-center" title="Cancel">
                        <i class="bi bi-x-circle fs-5"></i>
                    </a>
                    <button type="submit" class="btn d-flex align-items-center justify-content-center" style="background-color:#27CCF5; color:#fff;" title="Upload">
                        <i class="bi bi-upload fs-5"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Filter tenants based on selected property
    const propertySelect = document.getElementById('property_id');
    const tenantSelect = document.getElementById('tenant_id');

    propertySelect.addEventListener('change', function() {
        const selectedPropertyName = propertySelect.options[propertySelect.selectedIndex].text;
        Array.from(tenantSelect.options).forEach(opt => {
            if(opt.value === "" || opt.text.includes(`(${selectedPropertyName})`)) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
        tenantSelect.value = '';
    });
</script>

<style>
/* Icon zote kwenye page hii ziwe kubwa kidogo */
.bi {
  font-size: 1.25rem; /* ongeza kama unataka kubwa zaidi */
  vertical-align: middle;
}
</style>
@endsection
