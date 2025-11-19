@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-building fs-6" style="color:#27CCF5"></i> My Properties</h6>
        </div>

        <div class="table-responsive p-2">
            <table id="propertiesTable" class="table table-hover table-sm align-middle mb-0" style="font-size:.875rem;">
                <thead class="bg-light text-secondary text-uppercase text-xxs">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th class="text-center">Units</th>
                        <th class="text-center">Tenants</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($properties as $property)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $property->name }}</td>
                        <td>{{ $property->location ?? '—' }}</td>
                        <td class="text-center">{{ $property->units()->count() }}</td>
                        <td class="text-center">{{ $property->tenants()->count() }}</td>
                        <td>{{ $property->created_at?->format('d M Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('landlord.properties.show', $property) }}" 
                               class="btn btn-sm py-0 px-1" title="View">
                                <i class="bi bi-eye fs-6"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.table-sm > :not(caption) > * > * { padding: .35rem .45rem; }
.card-body { padding: .5rem; }
.card-header { padding: .5rem 1rem; }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#propertiesTable').DataTable({
        paging: true,          // enable pagination
        pageLength: 10,        // default 10 per page
        lengthMenu: [5, 10, 25, 50],
        ordering: true,        // enable sorting
        info: true,            // show table info
        searching: true,       // enable search
        columnDefs: [
            { orderable: false, targets: [6] } // actions column not sortable
        ]
    });
});
</script>
@endsection
