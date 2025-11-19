@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-4">
    <h3 class="mb-4 text-primary"><i class="bi bi-building"></i> Add New Unit</h3>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-2" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-2" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.units.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    {{-- Property --}}
                    <div class="col-md-6">
                        <label for="property_id" class="form-label fw-bold">Property</label>
                        <select name="property_id" id="property_id" class="form-select" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->name }}</option>
                            @endforeach
                        </select>
                        @error('property_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Unit Number --}}
                    <div class="col-md-6">
                        <label for="unit_number" class="form-label fw-bold">Unit Number</label>
                        <input type="text" name="unit_number" id="unit_number" class="form-control" placeholder="Enter unit number" required>
                        @error('unit_number') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Rent Amount --}}
                    <div class="col-md-6">
                        <label for="rent_amount" class="form-label fw-bold">Rent Amount (Tsh)</label>
                        <input type="number" name="rent_amount" id="rent_amount" class="form-control" step="0.01" placeholder="Enter rent amount" required>
                        @error('rent_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Deposit Amount --}}
                    <div class="col-md-6">
                        <label for="deposit_amount" class="form-label fw-bold">Deposit Amount (Tsh)</label>
                        <input type="number" name="deposit_amount" id="deposit_amount" class="form-control" step="0.01" placeholder="Enter deposit amount">
                        @error('deposit_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Occupied --}}
                    <div class="col-md-6">
                        <label for="is_occupied" class="form-label fw-bold">Occupied?</label>
                        <select name="is_occupied" id="is_occupied" class="form-select" required>
                            <option value="0">Vacant</option>
                            <option value="1">Occupied</option>
                        </select>
                        @error('is_occupied') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                {{-- Buttons on the right --}}
                <div class="mt-4 d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-save-icon" title="Save Unit">
                        <i class="bi bi-check-circle fs-5"></i>
                    </button>
                    <a href="{{ route('landlord.units.index') }}" class="btn btn-cancel-icon" title="Cancel">
                        <i class="bi bi-x-circle fs-5"></i>
                    </a>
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
