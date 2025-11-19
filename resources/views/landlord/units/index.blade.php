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
            <h6 class="mb-0"><i class="bi bi-building text-primary fs-5"></i> Units</h6>
            <div>
                <button class="btn btn-sm btn-success me-1" onclick="exportCSV()">
                    <i class="bi bi-file-earmark-arrow-down fs-6"></i> Export CSV
                </button>
                <button class="btn btn-sm btn-secondary me-1" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                    <i class="bi bi-file-earmark-arrow-up fs-6"></i> Import CSV
                </button>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createUnitModal">
                    <i class="bi bi-plus-circle fs-6"></i> Add Unit
                </button>
            </div>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-dismissible fade show small m-2" role="alert" style="background-color: #e0e3e3ff; color: #541ce1ff;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" ></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-dismissible fade show small m-2" role="alert" style="background-color: #f6eeeeff; color: #da192cff;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Units Table --}}
        <div class="table-responsive p-2">
            <table id="unitsTable" class="table table-hover table-sm align-middle mb-0" style="font-size:.85rem;">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Unit Number</th>
                        <th>Property</th>
                        <th>Occupied</th>
                        <th>Rent Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($units as $unit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $unit->unit_number }}</td>
                        <td>{{ $unit->property->name ?? '-' }}</td>
                        <td>{{ $unit->is_occupied ? 'Yes' : 'No' }}</td>
                        <td>{{ number_format($unit->rent_amount, 2) }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light py-0 px-1 me-1" data-bs-toggle="modal" data-bs-target="#editUnitModal{{ $unit->id }}">
                                <i class="bi bi-pencil-square text-warning fs-6"></i>
                            </button>
                            <form action="{{ route('landlord.units.destroy',$unit->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light py-0 px-1" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash text-danger fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editUnitModal{{ $unit->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('landlord.units.update', $unit->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-header text-dark">
                                        <h5 class="modal-title"><i class="bi bi-pencil-square text-primary"></i> Edit Unit</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="form-label fw-bold">Unit Number</label>
                                        <input type="text" name="unit_number" class="form-control" value="{{ $unit->unit_number }}" required>

                                        <label class="form-label fw-bold mt-2">Rent Amount</label>
                                        <input type="number" name="rent_amount" class="form-control" value="{{ $unit->rent_amount ?? 0 }}" required>

                                        <label class="form-label fw-bold mt-2">Occupied</label>
                                        <select name="is_occupied" class="form-select">
                                            <option value="0" {{ $unit->is_occupied ? '' : 'selected' }}>No</option>
                                            <option value="1" {{ $unit->is_occupied ? 'selected' : '' }}>Yes</option>
                                        </select>

                                        <label class="form-label fw-bold mt-2">Property</label>
                                        <select name="property_id" class="form-select select2" required>
                                            @foreach(auth()->user()->properties as $property)
                                                <option value="{{ $property->id }}" {{ $unit->property_id == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                                            @endforeach
                                        </select>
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

{{-- Create Unit Modal --}}
<div class="modal fade" id="createUnitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('landlord.units.store') }}" method="POST">
                @csrf
                <div class="modal-header text-dark">
                    <h5 class="modal-title"><i class="bi bi-plus-circle text-primary"></i> Add Unit</h5>
                    <button type="button" class="btn-close btn-close-white fs-6" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-bold">Property</label>
                    <select name="property_id" class="form-select select2" required>
                        <option value="">-- Select Property --</option>
                        @foreach(auth()->user()->properties as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label fw-bold mt-2">Unit Number</label>
                    <input type="text" name="unit_number" class="form-control" required>

                    <label class="form-label fw-bold mt-2">Rent Amount</label>
                    <input type="number" name="rent_amount" class="form-control" value="0" required>

                    <label class="form-label fw-bold mt-2">Occupied</label>
                    <select name="is_occupied" class="form-select">
                        <option value="0" selected>No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Import CSV Modal --}}
<div class="modal fade" id="importCsvModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{ route('landlord.units.importCsv') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header text-dark">
                    <h5 class="modal-title"><i class="bi bi-file-earmark-arrow-up"></i> Import Units CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-bold">CSV File</label>
                    <input type="file" name="file" class="form-control" accept=".csv" required>
                    <small class="text-muted">File format: property_name,unit_number,rent_amount,deposit_amount,status</small>

                    @if(session('import_errors'))
                        <div class="mt-3">
                            <small class="text-danger fw-bold">Rows with Errors:</small>
                            <table class="table table-sm table-bordered mt-1">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Row Data</th>
                                        <th>Error</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('import_errors') as $index => $error)
                                        <tr class="table-danger" title="{{ $error['message'] }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $error['row'] ?? '' }}</td>
                                            <td>{{ $error['message'] ?? 'Invalid data' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary"><i class="bi bi-upload"></i> Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#unitsTable').DataTable({
        paging: true,
        lengthChange: true,
        searching: true,
        ordering: true,
        info: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        columnDefs: [
            { orderable: false, targets: 5 } // Actions column not orderable
        ]
    });

    // Initialize Select2 inside modals
    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            dropdownParent: $(this),
            width: '100%'
        });
    });

    // Show Import CSV Modal if there are import errors
    @if(session('import_errors'))
        $('#importCsvModal').modal('show');
    @endif
});

// Export CSV
function exportCSV() {
    window.location.href = "{{ route('landlord.units.exportCsv') }}";
}
</script>
@endsection
