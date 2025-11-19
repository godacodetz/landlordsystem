@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-person-lines-fill me-1"></i> Edit Landlord</h6>
            <a href="{{ route('admin.landlords.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.landlords.update', $landlord->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-bold">Name</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="{{ old('name', $landlord->name) }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="{{ old('email', $landlord->email) }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold">New Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                        <small class="text-muted">Leave blank to keep current password</small>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="busness_name" class="form-label fw-bold">Business Name</label>
                        <input type="text" name="busness_name" id="busness_name" class="form-control" 
                               value="{{ old('busness_name', $landlord->busness_name) }}" required>
                        @error('busness_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-info fw-bold fs-6" style="background-color:#27CCF5; border:none;" title="Update Landlord">
                        <i class="bi bi-check-lg fs-4"></i>
                    </button>
                    <a href="{{ route('admin.landlords.index') }}" class="btn btn-secondary fw-bold fs-6" title="Cancel">
                        <i class="bi bi-x-lg fs-4"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
