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
            <h6 class="mb-0">
                <i class="bi bi-house-door me-1"></i> My Leases
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table id="leasesTable" class="table table-striped table-hover table-sm align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th><i class="bi bi-hash"></i> #</th>
                        <th><i class="bi bi-building"></i> Property</th>
                        <th><i class="bi bi-currency-dollar"></i> Rent Amount</th>
                        <th><i class="bi bi-calendar-event"></i> Start Date</th>
                        <th><i class="bi bi-calendar-event"></i> End Date</th>
                        <th><i class="bi bi-info-circle"></i> Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leases as $lease)
                        <tr>
                            <td>{{ $lease->id }}</td>
                            <td>{{ $lease->property->name ?? 'N/A' }}</td>
                            <td><strong>Tsh {{ number_format($lease->rent, 2) }}</strong></td>
                            <td>{{ $lease->start_date->format('d M Y') }}</td>
                            <td>{{ $lease->end_date->format('d M Y') }}</td>
                            <td>{{ ucfirst($lease->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No leases found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Initialize DataTables -->
<script>
$(document).ready(function() {
    $('#leasesTable').DataTable({
        "paging": true,
        "pageLength": 10,
        "lengthMenu": [5, 10, 25, 50],
        "searching": true,
        "ordering": true,
        "order": [[0, "desc"]],
        "info": true,
        "columnDefs": [
            { "orderable": true, "targets": "_all" } // allow sorting on all columns
        ],
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ leases",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Prev"
            }
        }
    });
});
</script>
@endsection
