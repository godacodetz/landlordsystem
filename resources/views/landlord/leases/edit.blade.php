@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h6 class="mb-0 text-primary"><i class="bi bi-calendar-event me-1"></i> Edit Lease Duration</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('landlord.leases.updateDuration', $lease->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Start Date --}}
                    <div class="col-md-6">
                        <label for="start_date" class="form-label fw-bold">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" 
                               value="{{ old('start_date', $lease->start_date) }}" required>
                        @error('start_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- End Date --}}
                    <div class="col-md-6">
                        <label for="end_date" class="form-label fw-bold">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" 
                               value="{{ old('end_date', $lease->end_date) }}" required>
                        @error('end_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                {{-- Buttons Right Aligned --}}
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn update-btn fs-4" title="Update Duration">
                        <i class="bi bi-check-circle"></i>
                    </button>
                    <a href="{{ route('landlord.leases.index') }}" class="btn btn-secondary fs-4" title="Cancel">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.update-btn {
    background-color: #27CCF5;
    color: #fff;
    border: none;
    padding: 0.5rem 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s;
}
.update-btn:hover {
    background-color: #1fb0da;
    color: #fff;
}
.fs-4 { font-size: 1.25rem !important; }
</style>
@endsection
