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
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-people"></i> Tenants</h6>

            <div class="text-end">
                <a href="{{ route('cashier.tenants.export', 'csv') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
                </a>
                <a href="{{ route('cashier.tenants.export', 'pdf') }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="tenantsTable" class="table table-hover align-middle mb-0" style="font-size:.875rem;">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Property</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tenants as $tenant)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tenant->user->name ?? '' }}</td>
                            <td>{{ $tenant->user->email ?? '' }}</td>
                            <td>{{ $tenant->user->phone ?? '' }}</td>
                            <td>
                                <span class="badge bg-{{ $tenant->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($tenant->user->status ?? '') }}
                                </span>
                            </td>
                            <td>{{ $tenant->property->name ?? '' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Initialize DataTables --}}
<script>
$(document).ready(function () {
    $('#tenantsTable').DataTable({
        // entries select
        "lengthMenu": [ 10, 15, 20, 50, 100],
        // enable bootstrap 5 pagination style
        "pagingType": "full_numbers",
        // optional: language tweaks
        "language": {
            "lengthMenu": "Show _MENU_ entries per page",
            "search": "Search:",
            "paginate": {
                "first": "<<",
                "last": ">>",
                "next": ">",
                "previous": "<"
            }
        }
    });
});
</script>
@endsection
