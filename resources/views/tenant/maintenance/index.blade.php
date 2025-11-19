@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-tools me-2"></i> My Maintenance Requests</h6>
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#newRequestModal">
                <i class="bi bi-plus-lg me-1"></i> New Request
            </button>
        </div>

        <div class="card-body p-0">
            @if($requests->count())
                <div class="table-responsive">
                    <table id="maintenanceTable" class="table table-striped table-hover table-sm align-middle mb-0">
                        <thead class="table-white">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Requested On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $index => $request)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $request->title }}</td>
                                    <td>{{ Str::limit($request->description, 50) }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($request->priority == 'high') bg-danger 
                                            @elseif($request->priority == 'medium') bg-warning text-dark 
                                            @else bg-success @endif"
                                            data-bs-toggle="tooltip" title="{{ ucfirst($request->priority) }}">
                                            {{ ucfirst($request->priority) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if($request->status == 'pending') bg-secondary 
                                            @elseif($request->status == 'in_progress') bg-info text-dark
                                            @else bg-success @endif"
                                            data-bs-toggle="tooltip" title="{{ ucfirst(str_replace('_',' ', $request->status)) }}">
                                            {{ ucfirst(str_replace('_',' ', $request->status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $request->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-light m-3 text-center">
                    You have not submitted any maintenance requests yet.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="newRequestModal" tabindex="-1" aria-labelledby="newRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('tenant.maintenance.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="newRequestModalLabel">New Maintenance Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="lease_id" class="form-label">Lease</label>
                        <select name="lease_id" id="lease_id" class="form-select" required>
                            <option value="">Select Lease</option>
                            @foreach(auth()->user()->leases as $lease)
                                <option value="{{ $lease->id }}">
                                    {{ $lease->property->name }} - Unit {{ $lease->unit->unit_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="priority" class="form-label">Priority</label>
                        <select name="priority" id="priority" class="form-select">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Initialize DataTables and tooltips -->
<script>
$(document).ready(function() {
    $('#maintenanceTable').DataTable({
        "paging": true,
        "pageLength": 10,
        "lengthMenu": [5, 10, 25, 50],
        "searching": true,
        "ordering": true,
        "order": [[0, "desc"]],
        "info": true,
        "autoWidth": false, // fix incorrect column count
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ requests",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Prev"
            }
        }
    });

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (el) {
        return new bootstrap.Tooltip(el)
    });
});
</script>
@endsection
