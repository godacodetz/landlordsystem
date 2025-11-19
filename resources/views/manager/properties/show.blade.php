{{-- resources/views/manager/properties/show.blade.php --}}
@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-building"></i> Property: {{ $property->name }}
            </h5>
            <a href="{{ route('manager.properties.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Location:</strong> {{ $property->location }}
                </div>
                <div class="col-md-4">
                    <strong>Max Units:</strong> {{ $property->max_unit }}
                </div>
                <div class="col-md-4">
                    <strong>Total Units:</strong> {{ $property->units->count() }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="unitSearch" class="form-control form-control-sm" placeholder="🔍 Search unit or tenant...">
                </div>
            </div>

            <h6 class="mt-2"><i class="bi bi-house"></i> Units List</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle" id="unitsTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Unit Name</th>
                            <th>Status</th>
                            <th>Tenant</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($property->units as $index => $unit)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="unit-name">{{ $unit->unit_number }}</td>
                            <td>
                                @php
                                    switch($unit->is_occupied) {
                                        case 1:
                                            $statusText = 'Occupied';
                                            $statusClass = 'bg-success text-white';
                                            break;
                                        case 0:
                                            $statusText = 'Vacant';
                                            $statusClass = 'bg-warning text-dark';
                                            break;
                                        case 2:
                                            $statusText = 'Maintenance';
                                            $statusClass = 'bg-danger text-white';
                                            break;
                                        default:
                                            $statusText = 'Unknown';
                                            $statusClass = 'bg-secondary text-white';
                                    }
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td class="tenant-name">
                                @if($unit->tenant) 
                                    <strong>{{ $unit->tenant->user->name }}</strong>
                                @else
                                    <em>No tenant</em>
                                @endif
                            </td>
                            <td>
                                @php
                                    $activeLease = $unit->leases()->where('status','active')->first();
                                @endphp
                                @if($activeLease)
                                    <a href="{{ route('manager.leases.show', $activeLease->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                       <i class="bi bi-file-text"></i> View Lease
                                    </a>
                                @else
                                    <span class="text-muted">No active lease</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @if($property->units->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">No units found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('unitSearch');
    const rows = document.querySelectorAll('#unitsTable tbody tr');

    searchInput.addEventListener('keyup', function () {
        const term = this.value.toLowerCase();
        rows.forEach(row => {
            const unit = row.querySelector('.unit-name')?.textContent.toLowerCase() || '';
            const tenant = row.querySelector('.tenant-name')?.textContent.toLowerCase() || '';
            if (unit.includes(term) || tenant.includes(term)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endsection
