@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container mt-4">
    <h3 class="mb-4 text-primary"><i class="bi bi-person-plus-fill"></i> Add New Tenant</h3>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.tenants.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Property -->
                    <div class="col-md-6">
                        <label for="property_id" class="form-label fw-bold">Property</label>
                        <select name="property_id" id="property_id" class="form-select select2" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->name }}</option>
                            @endforeach
                        </select>
                        @error('property_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Unit -->
                    <div class="col-md-6">
                        <label for="unit_id" class="form-label fw-bold">Unit</label>
                        <select name="unit_id" id="unit_id" class="form-select select2" required>
                            <option value="">-- Select Unit --</option>
                        </select>
                        @error('unit_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter full name" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-bold">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number">
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Email (Login)</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter email" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12">
                        <small class="text-muted">Default password for tenant login: <strong>123456789</strong></small>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn fw-bold" style="background-color:#27CCF5; color:#fff;">
                        <i class="bi bi-check-circle me-1 fs-4"></i> Save
                    </button>
                    <a href="{{ route('landlord.tenants.index') }}" class="btn btn-secondary fw-bold">
                        <i class="bi bi-x-circle me-1 fs-4"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    $('.select2').select2();

    // Fetch units dynamically
    $('#property_id').on('change', function () {
        let propertyId = $(this).val();
        let unitSelect = $('#unit_id');

        unitSelect.html('<option value="">Loading...</option>');

        if (propertyId) {
            $.ajax({
                url: "{{ route('get.units.by.property') }}",
                type: "GET",
                data: { property_id: propertyId },
                success: function (response) {
                    unitSelect.empty().append('<option value="">-- Select Unit --</option>');
                    if (response.units && response.units.length > 0) {
                        $.each(response.units, function (index, unit) {
                            unitSelect.append(
                                `<option value="${unit.id}">${unit.unit_number} (${unit.rent_amount} TZS)</option>`
                            );
                        });
                    } else {
                        unitSelect.append('<option value="">No available units</option>');
                    }
                },
                error: function () {
                    unitSelect.empty().append('<option value="">Error loading units</option>');
                }
            });
        } else {
            unitSelect.html('<option value="">-- Select Unit --</option>');
        }
    });
});
</script>
@endsection
