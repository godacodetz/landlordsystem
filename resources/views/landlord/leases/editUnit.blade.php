@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h6 class="mb-0 text-primary"><i class="bi bi-house-door me-1"></i> Change Unit / Property</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('landlord.leases.updateUnit', $lease->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Property --}}
                    <div class="col-md-6">
                        <label for="property_id" class="form-label fw-bold">Property</label>
                        <select name="property_id" id="property_id" class="form-select" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                @php
                                    $allUnitsTaken = $property->units->every(fn($u) => \App\Models\Lease::where('unit_id',$u->id)
                                        ->where('status','active')->exists());
                                @endphp
                                @if(!$allUnitsTaken || $lease->property_id == $property->id)
                                    <option value="{{ $property->id }}" 
                                        {{ $lease->property_id == $property->id ? 'selected' : '' }}>
                                        {{ $property->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- Unit --}}
                    <div class="col-md-6">
                        <label for="unit_id" class="form-label fw-bold">Unit</label>
                        <select name="unit_id" id="unit_id" class="form-select" required>
                            <option value="">-- Select Unit --</option>
                            @foreach($units as $unit)
                                @php
                                    $isTaken = \App\Models\Lease::where('unit_id',$unit->id)
                                        ->where('status','active')->exists();
                                @endphp
                                @if(!$isTaken || $lease->unit_id == $unit->id)
                                    <option value="{{ $unit->id }}" 
                                        {{ $lease->unit_id == $unit->id ? 'selected' : '' }}
                                        data-property="{{ $unit->property_id }}">
                                        {{ $unit->unit_number }} ({{ $unit->property->name ?? '-' }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Buttons Right Aligned --}}
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn update-btn fs-4" title="Update Unit/Property">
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

<script>
document.getElementById('property_id').addEventListener('change', function() {
    const propertyId = this.value;
    const unitSelect = document.getElementById('unit_id');
    for(let option of unitSelect.options){
        if(option.value === "") continue;
        option.style.display = option.dataset.property == propertyId ? 'block' : 'none';
    }
    unitSelect.value = "{{ $lease->unit_id }}"; // Reset selection
});
</script>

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
