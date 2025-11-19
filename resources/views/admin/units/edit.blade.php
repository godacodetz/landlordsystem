@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">All Units</h6>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.units.create') }}">
                <i class="bi bi-plus-lg"></i> Add Unit
            </a>
        </div>

        <div class="card-body px-3 pt-3">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm align-middle" id="units-table">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>#</th>
                            <th>Unit Number</th>
                            <th>Property</th>
                            <th>Rent</th>
                            <th>Deposit</th>
                            <th>Status</th>
                            <th>Tenant</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($units as $unit)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $unit->unit_number }}</td>
                            <td>{{ $unit->property->name ?? '-' }}</td>
                            <td>{{ number_format($unit->rent_amount) }}</td>
                            <td>{{ number_format($unit->deposit_amount) }}</td>
                            <td>
                                @if($unit->tenant_id)
                                    <span class="badge bg-danger">Taken</span>
                                @else
                                    <span class="badge bg-success">Vacant</span>
                                @endif
                            </td>
                            <td>{{ $unit->tenant->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.units.edit', $unit->id) }}" class="btn btn-success btn-sm">Edit</a>
                                <form action="{{ route('admin.units.destroy', $unit->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No units available.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#units-table').DataTable();
});
</script>
@endsection
