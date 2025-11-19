@extends('layouts.app')

@section('content')
<!-- CSS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-building text-primary fs-5"></i> Properties</h6>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createPropertyModal">
                <i class="bi bi-plus-circle fs-6"></i> Add Property
            </button>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert  alert-dismissible fade show small m-2" role="alert" style="background-color:F5EFED">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert">X</button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-dismissible fade show small m-2" role="alert" style="background-color:F5EFED">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert">X</button>
            </div>
        @endif

        {{-- Properties Table --}}
        <div class="table-responsive p-2">
            <table id="propertiesTable" class="table table-hover table-sm align-middle mb-0" style="font-size:.85rem;">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Landlord</th>
                        <th>Type</th>
                        <th>Max Units</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($properties as $property)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $property->name }}</td>
                        <td>{{ $property->landlord->name ?? '-' }}</td>
                        <td>{{ $property->type ?? '-' }}</td>
                        <td>{{ $property->max_units }}</td>
                        <td>{{ $property->location ?? '-' }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light py-0 px-1 me-1" data-bs-toggle="modal" data-bs-target="#editPropertyModal{{ $property->id }}">
                                <i class="bi bi-pencil-square text-warning fs-6"></i>
                            </button>
                            <form action="{{ route('admin.properties.destroy',$property->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light py-0 px-1" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash text-danger fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editPropertyModal{{ $property->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('admin.properties.update', $property->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-header text-dark">
                                        <h5 class="modal-title"><i class="bi bi-pencil-square" style="color:#27CCF5"></i> Edit Property</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="form-label fw-bold">Landlord</label>
                                        <select name="landlord_id" class="form-select select2" required>
                                            @foreach($landlords as $landlord)
                                                <option value="{{ $landlord->id }}" {{ $property->landlord_id == $landlord->id ? 'selected' : '' }}>
                                                    {{ $landlord->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <label class="form-label fw-bold mt-2">Property Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $property->name }}" required>

                                        <label class="form-label fw-bold mt-2">Type</label>
                                        <input type="text" name="type" class="form-control" value="{{ $property->type }}">

                                        <label class="form-label fw-bold mt-2">Max Units</label>
                                        <input type="number" name="max_units" class="form-control" value="{{ $property->max_units }}" required>

                                        <label class="form-label fw-bold mt-2">Location</label>
                                        <input type="text" name="location" class="form-control" value="{{ $property->location }}">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-info"><i class="bi bi-check-circle"></i> Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Create Modal --}}
<div class="modal fade" id="createPropertyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.properties.store') }}" method="POST">
                @csrf
                <div class="modal-header  text-dark">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"  style="color:#27CCF5"></i> Add Property</h5>
                    <button type="button" class="btn-close btn-close-white fs-6" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-bold">Landlord</label>
                    <select name="landlord_id" class="form-select select2" required>
                        <option value="">-- Select Landlord --</option>
                        @foreach($landlords as $landlord)
                            <option value="{{ $landlord->id }}">{{ $landlord->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label fw-bold mt-2">Property Name</label>
                    <input type="text" name="name" class="form-control" required>

                    <label class="form-label fw-bold mt-2">Type</label>
                    <input type="text" name="type" class="form-control">

                    <label class="form-label fw-bold mt-2">Max Units</label>
                    <input type="number" name="max_units" class="form-control" required>

                    <label class="form-label fw-bold mt-2">Location</label>
                    <input type="text" name="location" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function() {
    // DataTable init
    $('#propertiesTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthMenu: [5, 10, 25, 50],
        pageLength: 10,
        ordering: true,
        columnDefs: [{ orderable: false, targets: 6 }]
    });

    // Select2 inside modals
    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            dropdownParent: $(this)
        });
    });
});
</script>
@endsection
