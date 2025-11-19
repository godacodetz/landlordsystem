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
            <h6 class="mb-0"><i class="bi bi-file-earmark-text me-1"></i> My Documents</h6>
        </div>

        @if($documents->count())
            <div class="table-responsive shadow-sm rounded">
                <table id="documentsTable" class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Document Name</th>
                            <th>Lease / Property</th>
                            <th>Uploaded On</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $document)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-medium">
                                    <a href="{{ route('tenant.documents.preview', $document) }}" class="text-decoration-none">
                                        {{ $document->name }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $document->lease->property->name ?? 'Lease #'.$document->lease_id }}
                                    </span>
                                </td>
                                <td>{{ $document->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('tenant.documents.preview', $document) }}" 
                                        class="btn btn-sm btn-info shadow-sm me-1" target="_blank" title="Preview">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('tenant.documents.download', $document) }}" 
                                        class="btn btn-sm btn-primary shadow-sm" title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-info-circle me-1"></i>
                <p>No documents uploaded yet.</p>

                <!-- Button ya ku-generate lease/contract -->
                @if(auth()->user()->leases->count())
                    <form action="{{ route('tenant.documents.generate') }}" method="POST">
                        @csrf
                        <select name="lease_id" class="form-select mb-2" required>
                            <option value="">Select Lease</option>
                            @foreach(auth()->user()->leases as $lease)
                                <option value="{{ $lease->id }}">
                                    {{ $lease->property->name ?? 'Lease #'.$lease->id }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-file-earmark-text"></i> Generate Lease/Contract
                        </button>
                    </form>
                @else
                    <p class="text-muted">No leases found to generate documents.</p>
                @endif
            </div>
        @endif
    </div>
</div>

<script>
$(document).ready(function() {
    $('#documentsTable').DataTable({
        "paging": true,
        "pageLength": 10,
        "lengthMenu": [5, 10, 25, 50],
        "searching": true,
        "ordering": true,
        "info": true,
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ documents",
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
