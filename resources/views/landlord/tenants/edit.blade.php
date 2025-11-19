@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-4">
    <h4 class="mb-4 text-primary"><i class="bi bi-person-lines-fill me-1"></i> Edit Tenant</h4>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.tenants.update', $tenant) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Property --}}
                    <div class="col-md-6">
                        <label for="property_id" class="form-label fw-bold">Property</label>
                        <select name="property_id" class="form-select" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" 
                                    {{ $tenant->property_id == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Full Name --}}
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $tenant->user->name ?? '' }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-bold">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $tenant->user->phone ?? '' }}">
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Email/Login --}}
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">Email (Login)</label>
                        <input type="email" name="email" class="form-control" value="{{ $tenant->user->email ?? '' }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Password --}}
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold">Password <small class="text-muted">(leave blank to keep current)</small></label>
                        <input type="password" name="password" class="form-control">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn fw-bold" style="background-color:#27CCF5; color:#fff;">
                        <i class="bi bi-check-circle me-1 fs-4" title ="Update"></i> 
                    </button>
                    <a href="{{ route('landlord.tenants.index') }}" class="btn btn-secondary fw-bold">
                        <i class="bi bi-x-circle me-1 fs-4" title ="Canvel"></i> 
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
