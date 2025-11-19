@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header">
            <h6 class="mb-0 fw-bold">Edit Property</h6>
        </div>
        <div class="card-body px-3 pt-3">
            <form action="{{ route('admin.properties.update', $property->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Landlord -->
                    <div class="col-md-6">
                        <label class="form-label">Landlord</label>
                        <select name="landlord_id" class="form-control" required>
                            <option value="">Select Landlord</option>
                            @foreach($landlords as $landlord)
                                <option value="{{ $landlord->id }}" {{ $property->landlord_id == $landlord->id ? 'selected' : '' }}>
                                    {{ $landlord->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Name -->
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $property->name }}" required>
                    </div>

                    <!-- Type -->
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <input type="text" name="type" class="form-control" value="{{ $property->type }}">
                    </div>

                    <!-- Max Units -->
                    <div class="col-md-6">
                        <label class="form-label">Max Units</label>
                        <input type="number" name="max_units" class="form-control" value="{{ $property->max_units }}" required min="1">
                    </div>

                    <!-- Location -->
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="{{ $property->location }}">
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $property->description }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Update Property</button>
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
