@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid py-2">
   <div class="card shadow-sm border-0">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0"><i class="bi bi-files text-primary"></i> Documents</h6>
        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
            <i class="bi bi-upload"></i> Upload / Generate
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-dismissible fade show small" style="background-color: #d1e7dd; color: #748cecff;" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">X</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-dismissible fade show small" style="background-color: #fdf2f3ff; color: #721c24;" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">X</button>
    </div>
@endif

@if(session('info')) 
    <div class="alert alert-dismissible fade show small" style="background-color: #d1ecf1; color: #0c5460;" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">X</button>
    </div>
@endif

    @if($documents->count())
        <div class="table-responsive p-2">
            <table id="documentsTable" class="table table-hover table-sm align-middle mb-0 text-center">
                <thead class="table-light text-uppercase text-secondary">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Property</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $doc)
                    @php
                        $fileType = pathinfo($doc->file_path, PATHINFO_EXTENSION);
                        $badgeClass = match($fileType) {
                            'pdf' => 'bg-danger',
                            'doc','docx' => 'bg-primary',
                            'jpg','jpeg','png' => 'bg-success',
                            default => 'bg-secondary'
                        };
                        $fileSize = Storage::disk('public')->exists($doc->file_path)
                            ? number_format(Storage::disk('public')->size($doc->file_path)/1024,2).' KB' : '-';
                    @endphp
                    <tr>
                        <td></td>
                        <td class="fw-semibold">{{ $doc->name }}</td>
                        <td>{{ $doc->property?->name ?? '-' }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ strtoupper($fileType) }}</span></td>
                        <td>{{ $fileSize }}</td>
                        <td>{{ $doc->created_at->format('d M Y') }}</td>
                        <td>
                            <button class="btn btn-sm btn-light py-0 px-1" data-bs-toggle="modal" data-bs-target="#editDocumentModal{{ $doc->id }}">
                                <i class="bi bi-pencil-square text-warning fs-6"></i>
                            </button>
                            <form action="{{ route('landlord.documents.destroy', $doc) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light py-0 px-1" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash text-danger fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editDocumentModal{{ $doc->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-dark"><i class="bi bi-pencil"></i> Edit Document</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('landlord.documents.update', $doc) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Title</label>
                                            <input type="text" name="name" value="{{ $doc->name }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Property</label>
                                            <select name="property_id" class="form-select select2 w-100">
                                                @foreach($properties as $property)
                                                    <option value="{{ $property->id }}" {{ $doc->property_id == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Choose Action</label>
                                            <div class="d-flex gap-2">
                                                <div class="form-check">
                                                    <input class="form-check-input action-choice" type="radio" name="action_type" value="upload" checked>
                                                    <label class="form-check-label">Upload Document</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input action-choice" type="radio" name="action_type" value="generate">
                                                    <label class="form-check-label">Generate Lease</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3" id="uploadSection">
                                            <label class="form-label fw-bold">Replace File</label>
                                            <input type="file" name="file" class="form-control">
                                            <small>Current: <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank">View</a></small>
                                        </div>
                                        <div class="mb-3" id="generateSection" style="display:none;">
                                            <div class="alert alert-info p-2 mt-2">
                                                <i class="bi bi-info-circle"></i> Redirect to generate a new lease.
                                            </div>
                                            <a href="{{ route('landlord.leases.create') }}" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-file-earmark-plus"></i> Generate Lease
                                            </a>
                                        </div>
                                        <div class="text-end mt-3">
                                            <button type="submit" class="btn btn-info"><i class="bi bi-check-circle"></i> Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center m-2">No documents uploaded yet.</div>
    @endif
</div>

{{-- Upload Modal --}}
<div class="modal fade" id="uploadDocumentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-dark">
                <h5 class="modal-title"><i class="bi bi-upload"></i> Upload / Generate Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action=" " method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Property</label>
                        <select name="property_id" class="form-select select2 w-100" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Choose Action</label>
                        <div class="d-flex gap-2">
                            <div class="form-check">
                                <input class="form-check-input action-choice" type="radio" name="action_type" value="upload" checked>
                                <label class="form-check-label">Upload Document</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input action-choice" type="radio" name="action_type" value="generate">
                                <label class="form-check-label">Generate Lease</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" id="uploadSection">
                        <label class="form-label fw-bold">File</label>
                        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    </div>
                    <div class="mb-3" id="generateSection" style="display:none;">
                        <div class="alert alert-info p-2 mt-2">
                            <i class="bi bi-info-circle"></i> Click below to generate a document.
                        </div>
                        <a href="{{ route('landlord.documents.create') }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-file-earmark-plus"></i> Generate document
                        </a>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-info"><i class="bi bi-check-circle"></i> Proceed</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function() {
    // DataTable
    var table = $('#documentsTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        columnDefs: [{ orderable: false, targets: 6 }]
    });
    table.on('order.dt search.dt draw.dt', function() {
        table.column(0).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    // Initialize select2 on all selects inside modals
    $('.select2').select2({
        dropdownParent: $('.modal'),
        width: '100%',
        theme: 'bootstrap-5'
    });

    // Toggle upload / generate sections
    $(document).on('change', '.action-choice', function() {
        const selected = $(this).val();
        const modal = $(this).closest('form');
        const upload = modal.find('#uploadSection');
        const gen = modal.find('#generateSection');
        if (selected === 'upload') {
            upload.show(); gen.hide();
        } else {
            upload.hide(); gen.show();
        }
    });
});
</script>
@endsection
