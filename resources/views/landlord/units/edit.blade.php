@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container mt-4">
    <h3 class="mb-4 text-primary"><i class="bi bi-pencil-square"></i> Edit Unit</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.units.update', $unit) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Property --}}
                    <div class="col-md-6">
                        <label for="property_id" class="form-label fw-bold">Property</label>
                        <select name="property_id" id="property_id" class="form-select" required>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ $unit->property_id == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Unit Number --}}
                    <div class="col-md-6">
                        <label for="unit_number" class="form-label fw-bold">Unit Number</label>
                        <input type="text" name="unit_number" id="unit_number" class="form-control" value="{{ $unit->unit_number }}" required>
                        @error('unit_number') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Rent Amount --}}
                    <div class="col-md-6">
                        <label for="rent_amount" class="form-label fw-bold">Rent Amount (Tsh)</label>
                        <input type="number" name="rent_amount" id="rent_amount" step="0.01" class="form-control" value="{{ $unit->rent_amount }}" required>
                        @error('rent_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Deposit Amount --}}
                    <div class="col-md-6">
                        <label for="deposit_amount" class="form-label fw-bold">Deposit Amount (Tsh)</label>
                        <input type="number" name="deposit_amount" id="deposit_amount" step="0.01" class="form-control" value="{{ $unit->deposit_amount }}">
                        @error('deposit_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Occupied --}}
                    <div class="col-md-6">
                        <label for="is_occupied" class="form-label fw-bold">Occupied?</label>
                        <select name="is_occupied" id="is_occupied" class="form-select" required>
                            <option value="0" {{ $unit->is_occupied == 0 ? 'selected' : '' }}>Vacant</option>
                            <option value="1" {{ $unit->is_occupied == 1 ? 'selected' : '' }}>Occupied</option>
                        </select>
                        @error('is_occupied') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn fw-bold" style="background-color:#27CCF5">
                        <i class="bi bi-check-circle fs-4" title="Update"></i>
                    </button>
                    <a href="{{ route('landlord.units.index') }}" class="btn btn-secondary fw-bold ms-2">
                        <i class="bi bi-x-circle fs-4" title = "cancel" ></i> 
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
