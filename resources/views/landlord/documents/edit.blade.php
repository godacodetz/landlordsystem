@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h3 class="mb-4 text-primary"><i class="bi bi-pencil-square"></i> Edit Document</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.documents.update', $document) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Title -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="name" value="{{ $document->name }}" class="form-control" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Property -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Property</label>
                        <select name="property_id" class="form-select" required>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ $document->property_id == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- File -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Replace File (Optional)</label>
                        <input type="file" name="file" class="form-control">
                        <small class="form-text text-muted">
                            Current: 
                            <a href="{{ asset('storage/'.$document->file_path) }}" target="_blank" class="text-decoration-underline">
                                View File
                            </a>
                        </small>
                        @error('file')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Buttons on right -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('landlord.documents.index') }}" class="btn btn-cancel-icon" title="Cancel">
                        <i class="bi bi-x-circle fs-5"></i>
                    </a>
                    <button type="submit" class="btn btn-save-icon" title="Update Document">
                        <i class="bi bi-check-circle fs-5"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Custom button styles --}}
<style>
    .btn-save-icon {
        background-color: #27CCF5;
        border: none;
        color: #fff;
        padding: .5rem .7rem;
        border-radius: .375rem;
        transition: background-color .2s;
    }
    .btn-save-icon:hover {
        background-color: #1eb5da;
        color: #fff;
    }
    .btn-cancel-icon {
        background-color: #6c757d;
        border: none;
        color: #fff;
        padding: .5rem .7rem;
        border-radius: .375rem;
        transition: background-color .2s;
    }
    .btn-cancel-icon:hover {
        background-color: #5a6268;
        color: #fff;
    }
</style>
@endsection
