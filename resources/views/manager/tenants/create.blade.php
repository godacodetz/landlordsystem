@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<div class="container py-4">
    <h3 class="mb-3 text-success">Add New Tenant</h3>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('manager.tenants.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            {{-- Tenant Info --}}
            <div class="col-md-6">
                <label for="name" class="form-label">Tenant Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>

            {{-- Property Select --}}
            <div class="col-md-6">
                <label for="property_id" class="form-label">Select Property</label>
                <select name="property_id" id="property_id" class="form-select" required>
                    <option value="">-- Search Property --</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}">{{ $property->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Unit Select --}}
            <div class="col-md-6">
                <label for="unit_id" class="form-label">Assign Unit</label>
                <select name="unit_id" id="unit_id" class="form-select" required>
                    <option value="">-- Select Unit --</option>
                    {{-- options will load dynamically via JS --}}
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Save Tenant
            </button>
        </div>
    </form>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $('#property_id').on('change', function () {
            let propertyId = $(this).val();
            $('#unit_id').html('<option value="">Loading units...</option>');

            if (propertyId) {
                $.ajax({
                    url: "{{ route('manager.properties.units') }}", // route for AJAX
                    type: "GET",
                    data: { property_id: propertyId },
                    success: function (res) {
                        let options = '<option value="">-- Select Unit --</option>';
                        if(res.units.length > 0){
                            res.units.forEach(function(unit) {
                                options += `<option value="${unit.id}">${unit.unit_number}</option>`;
                            });
                        } else {
                            options = '<option value="">No available units</option>';
                        }
                        $('#unit_id').html(options);
                    },
                    error: function () {
                        $('#unit_id').html('<option value="">Error loading units</option>');
                    }
                });
            } else {
                $('#unit_id').html('<option value="">-- Select Unit --</option>');
            }
        });
    });
</script>
@endsection
