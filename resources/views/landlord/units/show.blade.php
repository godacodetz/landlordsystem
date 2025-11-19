@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container">
    <h3 class="mb-3">Unit Details</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>Property:</strong> {{ $unit->property->name ?? '-' }}</p>
            <p><strong>Unit No:</strong> {{ $unit->unit_number }}</p>
            <p><strong>Rent Amount:</strong> Tsh {{ number_format($unit->rent_amount, 2) }}</p>
            <p><strong>Deposited Amount:</strong> Tsh {{ number_format($unit->deposit_amount, 2) }}</p>
            <p><strong>Status:</strong>
                @if($unit->is_occupied)
                    <span class="badge bg-success">Occupied</span>
                @else
                    <span class="badge bg-warning">Vacant</span>
                @endif
            </p>
            <p><strong>Tenant:</strong> {{ $unit->tenant->user->name ?? 'No Tenant Assigned' }}</p>
        </div>
    </div>

    <a href="{{ route('landlord.units.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
