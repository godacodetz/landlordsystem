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
            <h6 class="mb-0"><i class="bi bi-people-fill text-primary fs-5"></i> Tenants</h6>
            <div>
                <button class="btn btn-sm btn-success me-2" id="exportCsvBtn">
                    <i class="bi bi-file-earmark-arrow-down fs-6"></i> Export CSV
                </button>
                <button class="btn btn-sm btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                    <i class="bi bi-upload fs-6"></i> Import CSV
                </button>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createTenantModal">
                    <i class="bi bi-plus-circle fs-6"></i> Add Tenant
                </button>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-dismissible fade show small m-2" style="background-color:#e8f5e9;color:#2e7d32;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-dismissible fade show small m-2" style="background-color:#ffebee;color:#c62828;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Tenants Table --}}
        <div class="table-responsive p-2">
            <table id="tenantsTable" class="table table-hover table-sm align-middle mb-0" style="font-size:.85rem;">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Property</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $tenant->user->name ?? '-' }}</td>
                        <td>{{ $tenant->user->phone ?? '-' }}</td>
                        <td>{{ $tenant->property->name ?? '-' }}</td>
                        <td>{{ $tenant->unit->unit_number ?? '-' }}</td>
                        <td>
                            @if($tenant->unit && $tenant->unit->is_occupied = 1)
                                <span class="badge text-info">Occupied</span>
                            @else
                                <span class="badge text-warning">Vacant</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{-- Edit Tenant --}}
                            <button class="btn btn-sm btn-light py-0 px-1 me-1" data-bs-toggle="modal" data-bs-target="#editTenantModal{{ $tenant->id }}">
                                <i class="bi bi-pencil-square text-warning fs-6"></i>
                            </button>
                            {{-- Contract Modal (show only if unit is NOT active) --}}{{-- Contract Modal (show only if unit is NOT active) --}}
                            @if(!$tenant->unit || $tenant->unit->status !== 'active')
                            <button class="btn btn-sm btn-light py-0 px-1 me-1" data-bs-toggle="modal" data-bs-target="#contractModal{{ $tenant->id }}">
                                <i class="bi bi-file-earmark-text text-info fs-6"></i>
                            </button>
                            @endif
                            {{-- Delete Tenant --}}
                            <form action="{{ route('landlord.tenants.destroy', $tenant->user_id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light py-0 px-1" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash text-danger fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Tenant Modal --}}
                    <div class="modal fade" id="editTenantModal{{ $tenant->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('landlord.tenants.update', $tenant) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="bi bi-pencil-square text-primary"></i> Edit Tenant</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="form-label">Property</label>
                                        <select name="property_id" class="form-select select2 property-select mb-2" data-unit="#edit_unit_{{ $tenant->id }}" required>
                                            <option value="">-- Select Property --</option>
                                            @foreach($properties as $property)
                                                <option value="{{ $property->id }}" {{ $tenant->property_id == $property->id ? 'selected' : '' }}>{{ $property->name }}</option>
                                            @endforeach
                                        </select>

                                        <label class="form-label">Unit</label>
                                        <select name="unit_id" id="edit_unit_{{ $tenant->id }}" class="form-select select2 mb-2" required>
                                            <option value="{{ $tenant->unit_id }}">{{ $tenant->unit->unit_number ?? '-' }}</option>
                                        </select>

                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="name" class="form-control mb-2" value="{{ $tenant->user->name ?? '-' }}" required>

                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" class="form-control mb-2" value="{{ $tenant->user->phone ?? '-' }}">

                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control mb-2" value="{{ $tenant->user->email ?? '-' }}" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-info"><i class="bi bi-check-circle"></i> Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Contract Modal --}}
                    <div class="modal fade" id="contractModal{{ $tenant->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form id="contractForm{{ $tenant->id }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="bi bi-file-earmark-text text-info"></i> Create Contract</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="tenant_id" value="{{ $tenant->user_id }}">
                                        <input type="hidden" name="property_id" value="{{ $tenant->property_id }}">
                                        <input type="hidden" name="unit_id" value="{{ $tenant->unit?->id ?? '' }}">
                                        <input type="hidden" name="landlord_id" value="{{ auth()->id() }}">

                                        <label class="form-label">Start Date</label>
                                        <input type="date" name="start_date" class="form-control mb-2" required>

                                        <label class="form-label">End Date</label>
                                        <input type="date" name="end_date" class="form-control mb-2" required>

                                        <label class="form-label">Contract File (PDF)</label>
                                        <input type="file" name="contract_file" class="form-control mb-2" accept=".pdf">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-success" id="saveContractBtn{{ $tenant->id }}">
                                            <i class="bi bi-check-circle"></i> Save Contract
                                        </button>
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

{{-- Create Tenant Modal --}}
<div class="modal fade" id="createTenantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('landlord.tenants.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle text-primary"></i> Add Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Property</label>
                    <select name="property_id" id="property_add" class="form-select select2 property-select mb-2" data-unit="#unit_add" required>
                        <option value="">-- Select Property --</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label">Unit</label>
                    <select name="unit_id" id="unit_add" class="form-select select2 mb-2" required>
                        <option value="">-- Select Unit --</option>
                    </select>

                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control mb-2" placeholder="Enter full name" required>

                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control mb-2" placeholder="Enter phone number">

                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Enter email" required>

                    <small class="text-muted">Default password: <strong>123456789</strong></small>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary"><i class="bi bi-check-circle"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Import CSV Modal --}}
<div class="modal fade" id="importCsvModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('landlord.tenants.import.csv') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-upload"></i> Import Tenants CSV</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Select CSV File</label>
          <input type="file" name="file" class="form-control mb-2" accept=".csv" required>
          <small class="text-muted">Columns: Name, Phone, Email, Property, Unit</small>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary"><i class="bi bi-check-circle"></i> Import</button>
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
$(function() {
    // DataTable
    $('#tenantsTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthMenu: [5,10,25,50],
        pageLength: 10,
        ordering: true,
        columnDefs: [{ orderable: false, targets: 6 }]
    });

    // Select2
    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({ dropdownParent: $(this) });
    });

    // Load Units AJAX
    function loadUnits(propertySelect) {
        let propertyId = propertySelect.val();
        let unitSelect = $(propertySelect.data('unit'));
        unitSelect.html('<option>Loading...</option>');
        if(propertyId){
            $.ajax({
                url: "{{ route('get.units.by.property') }}",
                type: "GET",
                data: { property_id: propertyId },
                success: function(response){
                    unitSelect.empty().append('<option value="">-- Select Unit --</option>');
                    response.units.forEach(unit => {
                        unitSelect.append(`<option value="${unit.id}">${unit.unit_number} (${unit.is_occupied ? 'Occupied' : 'Vacant'})</option>`);
                    });
                }
            });
        } else {
            unitSelect.html('<option value="">-- Select Unit --</option>');
        }
    }
    $('.property-select').on('change', function(){ loadUnits($(this)); });

    // Export CSV
    $('#exportCsvBtn').on('click', function() {
        window.location.href = "{{ route('landlord.tenants.export.csv') }}";
    });

    // Contract AJAX
 @foreach($tenants as $tenant)
$('#saveContractBtn{{ $tenant->id }}').on('click', function(e){
    e.preventDefault();
    let form = $('#contractForm{{ $tenant->id }}')[0];
    let formData = new FormData(form);

    // Add required fields for Lease store
    formData.append('rent',0); // default rent, adjust if needed
   // formData.append('tenant_id', '{{ $tenant->id }}');

    $.ajax({
        url: "{{ route('landlord.leases.store') }}", // same controller as you provided
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function(response){
            alert('Contract saved successfully!');
            $('#contractModal{{ $tenant->id }}').modal('hide');
            form.reset();
        },
        error: function(xhr){
            let err = 'Error saving contract. Please try again.';
            if(xhr.responseJSON && xhr.responseJSON.message){
                err = xhr.responseJSON.message;
            }
            alert(err);
            console.log(xhr.responseText);
        }
    });
});
@endforeach
});
</script>
@endsection
