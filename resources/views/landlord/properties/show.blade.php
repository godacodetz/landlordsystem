@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body {
        background-color: #f8f9fa;
    }

    .card {
        border-radius: 12px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 50% !important;
        background-color: #0092ff !important;
        color: #fff !important;
        border: none !important;
        margin: 0 3px !important;
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        transition: 0.2s;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background-color: #006fcc !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #007bff !important;
        color: #fff !important;
    }
    .dataTables_length select,
    .dataTables_filter input {
        border-radius: 8px;
        padding: 4px 8px;
        border: 1px solid #ccc;
    }

    thead th {
        background-color: #f1f3f6 !important;
        font-weight: 600;
    }

    .badge-status {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 text-primary">
            🏢 Property: {{ $property->name }}
        </h5>
        <a href="{{ route('landlord.properties.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    {{-- Property Details --}}
    <div class="card mb-3 shadow-sm border-0">
        <div class="card-body">
            <p class="mb-1"><strong>📍 Location:</strong> {{ $property->location ?? '—' }}</p>
            <p class="mb-1"><strong>🏘️ Total Units:</strong> {{ $property->units->count() }}</p>
            <p class="mb-0"><strong>👥 Total Tenants:</strong> {{ $property->tenants->count() }}</p>
        </div>
    </div>

    {{-- Units Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="unitsTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Unit Name</th>
                            <th>Rent (TZS)</th>
                            <th>Last Payment</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Tenant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($property->units as $unit)
                            @php
                                $tenant = optional($unit->tenant);
                                $payment = optional($unit->payments->last());
                                $isOccupied = $unit->tenant_id !== null && $unit->is_occupied == 1;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $unit->unit_number }}</td>
                                <td>{{ number_format($unit->rent_amount, 2) }}</td>
                                <td>{{ $payment->amount ?? '—' }}</td>
                                <td>{{ number_format($payment->balance ?? 0, 2) }}</td>
                                <td>
                                    @if ($isOccupied)
                                        <span class="badge bg-success badge-status">
                                            <i class="bi bi-door-open"></i> Occupied
                                        </span>
                                    @else
                                        <span class="badge bg-secondary badge-status">
                                            <i class="bi bi-door-closed"></i> Vacant
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $tenant->user->name ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#unitsTable').DataTable({
        pageLength: 8,
        lengthMenu: [5, 8, 15, 25],
        ordering: true,
        searching: true,
        info: true,
        language: {
            search: "🔍 Search:",
            lengthMenu: "Show _MENU_ per page",
            info: "Showing _START_ to _END_ of _TOTAL_ units",
            paginate: {
                previous: "⟨",
                next: "⟩"
            }
        }
    });
});
</script>
@endsection
