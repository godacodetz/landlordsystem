{{-- resources/views/landlord/leases/partials/lease-form.blade.php --}}
<div class="row g-3">
    {{-- Tenant --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tenant</label>
        <select name="tenant_id" class="form-select flat-field select2" required>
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
        <select name="property_id" class="form-select flat-field select2" required id="property-select">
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
        <select name="unit_id" class="form-select flat-field select2" required id="unit-select">
            <option value="">-- Select Unit --</option>
            @foreach($units as $unit)
                @php
                    $isTaken = \App\Models\Lease::where('unit_id',$unit->id)->where('status','active')->exists();
                @endphp
                @if(!$isTaken)
                    <option value="{{ $unit->id }}" data-property="{{ $unit->property_id }}" data-rent="{{ $unit->rent_amount }}">
                        {{ $unit->unit_number }} ({{ $unit->property?->name ?? 'N/A' }})
                    </option>
                @endif
            @endforeach
        </select>
    </div>

    {{-- Rent --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">Rent Amount</label>
        <input type="number" name="rent" step="0.01" class="form-control flat-field" id="rent-input" required readonly>
    </div>

    {{-- Dates --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">Start Date</label>
        <input type="date" name="start_date" class="form-control flat-field" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">End Date</label>
        <input type="date" name="end_date" class="form-control flat-field" required>
    </div>

    {{-- Contract --}}
    <div class="col-12">
        <label class="form-label fw-semibold">Upload Contract File</label>
        <input type="file" name="contract_file" class="form-control flat-field" accept="application/pdf,image/*">
    </div>
</div>
