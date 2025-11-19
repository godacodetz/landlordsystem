@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-header bg-white text-white rounded-top-4">
            <h6 class="mb-0">Create Lease / Contract</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('landlord.leases.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    {{-- Tenant --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tenant</label>
                        <select name="tenant_id" class="form-select border border-secondary rounded-3 shadow-sm" required>
                            <option value="">-- Select Tenant --</option>
                            @foreach($tenants as $tenant)
                                @php
                                    $hasActiveLease = \App\Models\Lease::where('tenant_id', $tenant->id)
                                        ->where('status', 'active')->exists();
                                @endphp
                                @if(!$hasActiveLease)
                                    <option value="{{ $tenant->id }}">{{ $tenant->name }} ({{ $tenant->email }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- Property --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Property</label>
                        <select name="property_id" class="form-select border border-secondary rounded-3 shadow-sm" required id="property-select">
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                @php
                                    $allUnitsTaken = $property->units->every(fn($u) => \App\Models\Lease::where('unit_id',$u->id)->where('status','active')->exists());
                                @endphp
                                @if(!$allUnitsTaken)
                                    <option value="{{ $property->id }}">{{ $property->name }} - {{ $property->location }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- Unit --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Unit</label>
                        <select name="unit_id" class="form-select border border-secondary rounded-3 shadow-sm" required id="unit-select">
                            <option value="">-- Select Unit --</option>
                            @foreach($units as $unit)
                                @php
                                    $isTaken = \App\Models\Lease::where('unit_id',$unit->id)->where('status','active')->exists();
                                @endphp
                                @if(!$isTaken)
                                    <option value="{{ $unit->id }}" 
                                            data-property="{{ $unit->property_id }}"
                                            data-rent="{{ $unit->rent_amount }}">
                                        {{ $unit->unit_number }} ({{ $unit->property->name }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- Rent --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Rent Amount</label>
                        <input type="number" name="rent" step="0.01" class="form-control border border-secondary rounded-3 shadow-sm" id="rent-input" required readonly>
                    </div>

                    {{-- Start Date --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" name="start_date" class="form-control border border-secondary rounded-3 shadow-sm" required>
                    </div>

                    {{-- End Date --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" name="end_date" class="form-control border border-secondary rounded-3 shadow-sm" required>
                    </div>

                    {{-- Contract File --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">Upload Contract File</label>
                        <input type="file" name="contract_file" class="form-control border border-secondary rounded-3 shadow-sm" accept="application/pdf,image/*">
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary rounded-3 shadow-sm">Save Lease</button>
                    <a href="{{ route('landlord.leases.index') }}" class="btn btn-outline-secondary rounded-3 shadow-sm">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const propertySelect = document.getElementById('property-select');
const unitSelect = document.getElementById('unit-select');
const rentInput = document.getElementById('rent-input');

// Filter units based on property selection
propertySelect.addEventListener('change', function(){
    const propertyId = this.value;
    for(let option of unitSelect.options){
        if(option.value === "") continue;
        option.style.display = option.dataset.property == propertyId ? 'block' : 'none';
    }
    unitSelect.value = "";
    rentInput.value = "";
});

// Auto-fill rent when unit is selected
unitSelect.addEventListener('change', function(){
    const selected = this.options[this.selectedIndex];
    rentInput.value = selected.dataset.rent || "";
});
</script>
@endsection
