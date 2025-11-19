@extends('layouts.app')

@section('content')
{{-- CSS --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h4 class="mb-2">Maintenance Requests</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMaintenanceModal">
            <i class="bi bi-plus-circle me-1"></i> Add Request
        </button>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show small">
            <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table --}}
    @if($reports->count())
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center" id="maintenanceTable">
                <thead class="bg-light text-secondary text-uppercase small">
                    <tr>
                        <th>#</th>
                        <th>Property</th>
                        <th>Tenant</th>
                        <th>Unit</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Cost (TZS)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $m)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $m->property->name ?? '-' }}</td>
                        <td>{{ $m->tenant->name ?? '-' }}</td>
                        <td>{{ $m->unit->name ?? '-' }}</td>
                        <td>{{ $m->title }}</td>
                        <td>
                            @php
                                $statusClass = match($m->status) {
                                    'pending' => 'bg-warning',
                                    'in_progress' => 'bg-info',
                                    'completed' => 'bg-success',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $m->status)) }}</span>
                        </td>
                        <td>{{ number_format($m->amount ?? 0) }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn"
                                data-id="{{ $m->id }}"
                                data-property="{{ $m->property_id }}"
                                data-lease="{{ $m->lease_id }}"
                                data-title="{{ $m->title }}"
                                data-status="{{ $m->status }}"
                                data-amount="{{ $m->amount }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('landlord.maintenance.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this request?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
        <div class="alert text-center py-4 bg-light">
            <i class="bi bi-info-circle me-2"></i>No maintenance requests found.
        </div>
    @endif
</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addMaintenanceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title"><i class="bi bi-wrench"></i> New Maintenance Request</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addMaintenanceForm" method="POST" action="{{ route('landlord.maintenance.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Property</label>
                        <select name="property_id" id="propertySelect" class="form-select select2" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Lease</label>
                        <select name="lease_id" id="leaseSelect" class="form-select select2" required>
                            <option value="">-- Select Lease --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter maintenance title" required>
                    </div>

                    <div class="mb-3">
                        <label>Estimated Cost (TZS)</label>
                        <input type="number" name="amount" class="form-control" placeholder="Enter estimated cost">
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select select2" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" id="addSpinner"></span> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editMaintenanceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning">
                <h6 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Maintenance</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editMaintenanceForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label>Property</label>
                        <select name="property_id" id="edit_property_id" class="form-select select2" required>
                            @foreach($properties as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Lease</label>
                        <select name="lease_id" id="edit_lease_id" class="form-select select2" required>
                            <option value="">-- Select Lease --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control" name="title" id="edit_title" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-select select2" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Cost (TZS)</label>
                        <input type="number" class="form-control" name="amount" id="edit_amount">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <span class="spinner-border spinner-border-sm d-none" id="editSpinner"></span> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function(){
    // Initialize Select2 globally
    $('.select2').select2({
        width: '100%'
    });

    // ADD MODAL Select2 setup
    $('#addMaintenanceModal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            dropdownParent: $('#addMaintenanceModal'),
            width: '100%'
        });
    });

    // EDIT MODAL Select2 setup
    $('#editMaintenanceModal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            dropdownParent: $('#editMaintenanceModal'),
            width: '100%'
        });
    });

    // Fetch leases for Add Modal
    $('#propertySelect').on('change', function(){
        let propertyId = $(this).val();
        $('#leaseSelect').html('<option>Loading...</option>');
        if(propertyId){
            $.get(`/landlord/properties/${propertyId}/leases`, function(data){
                let opt = '<option value="">-- Select Lease --</option>';
                data.forEach(l => opt += `<option value="${l.id}">Tenant: ${l.tenant_name} | Unit: ${l.unit_name}</option>`);
                $('#leaseSelect').html(opt);
            });
        } else {
            $('#leaseSelect').html('<option value="">-- Select Lease --</option>');
        }
    });

    // Edit button logic
    $('.edit-btn').click(function(){
        const id = $(this).data('id');
        const propertyId = $(this).data('property');
        const leaseId = $(this).data('lease');

        $('#edit_id').val(id);
        $('#edit_title').val($(this).data('title'));
        $('#edit_status').val($(this).data('status')).trigger('change');
        $('#edit_amount').val($(this).data('amount'));
        $('#editMaintenanceForm').attr('action', `/landlord/maintenance/${id}`);
        $('#edit_property_id').val(propertyId).trigger('change');

        $.get(`/landlord/properties/${propertyId}/leases`, (data) => {
            let opt = '<option value="">-- Select Lease --</option>';
            data.forEach(l => {
                const selected = l.id == leaseId ? 'selected' : '';
                opt += `<option value="${l.id}" ${selected}>Tenant: ${l.tenant_name} | Unit: ${l.unit_name}</option>`;
            });
            $('#edit_lease_id').html(opt).trigger('change');
        });

        $('#editMaintenanceModal').modal('show');
    });

    // Spinner show on submit
    $('#addMaintenanceForm, #editMaintenanceForm').on('submit', function(){
        $(this).find('.spinner-border').removeClass('d-none');
    });
});
</script>


<style>
.table-hover tbody tr:hover { background: #f7f7f7; cursor: pointer; }
.select2-container .select2-selection--single { height: 38px; padding: 5px 8px; border: 1px solid #ced4da; }
.spinner-border { width: 1rem; height: 1rem; }
</style>
@endsection
