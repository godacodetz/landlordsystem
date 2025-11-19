@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header">
            <h6 class="mb-0 fw-bold">{{ isset($property) ? 'Edit Property' : 'Add Property' }}</h6>
        </div>
        <div class="card-body px-3 pt-3">

            {{-- Display Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ isset($property) ? route('admin.properties.update', $property->id) : route('admin.properties.store') }}" method="POST">
                @csrf
                @if(isset($property)) 
                    @method('PUT') 
                @endif

                <div class="row g-3">
                    <!-- Landlord -->
                    <div class="col-md-6">
                        <label class="form-label">Landlord</label>
                        <select name="landlord_id" class="form-control" required>
                            <option value="">Select Landlord</option>
                            @foreach($landlords as $landlord)
                                <option value="{{ $landlord->id }}" 
                                    {{ (isset($property) && $property->landlord_id == $landlord->id) ? 'selected' : '' }}>
                                    {{ $landlord->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Property Name -->
                    <div class="col-md-6">
                        <label class="form-label">Property Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $property->name ?? old('name') }}" required>
                    </div>

                    <!-- Type -->
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <input type="text" name="type" class="form-control" value="{{ $property->type ?? old('type') }}">
                    </div>

                    <!-- Max Units -->
                    <div class="col-md-6">
                        <label class="form-label">Max Units</label>
                        <input type="number" name="max_units" class="form-control" value="{{ $property->max_units ?? old('max_units') }}" required min="1">
                    </div>

                    <!-- Location -->
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="{{ $property->location ?? old('location') }}">
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $property->description ?? old('description') }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">{{ isset($property) ? 'Update' : 'Save' }}</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
