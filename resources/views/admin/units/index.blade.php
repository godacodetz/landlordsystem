@extends('layouts.app')

@section('content')
<!-- CSS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<style>
/* FIX Select2 size equal to normal input */
.select2-container .select2-selection--single {
    height: 38px !important;
    padding: 6px 10px !important;
    border: 1px solid #ced4da !important;
    border-radius: 4px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 26px !important;
    font-size: 0.9rem !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}
.select2-container { width: 100% !important; }

/* Modal width and animation */
.custom-modal-left .modal-dialog,
.custom-modal-right .modal-dialog,
.custom-modal-center .modal-dialog {
    max-width: 600px;
    margin: 0;
}
.custom-modal-left .modal-dialog { transform: translateX(-100%); transition: transform 0.3s ease-out; }
.custom-modal-left.show .modal-dialog { transform: translateX(0); }
.custom-modal-right .modal-dialog { transform: translateX(100%); transition: transform 0.3s ease-out; }
.custom-modal-right.show .modal-dialog { transform: translateX(0); }
.custom-modal-center .modal-dialog { transition: transform 0.3s ease-out; }
</style>

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-door-open text-primary fs-5"></i> Units Management</h6>
            <button class="btn btn-sm btn-primary" id="addUnitBtn">
                <i class="bi bi-plus-circle fs-6"></i> Add Unit
            </button>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small m-2" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show small m-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive p-2">
            <table id="unitsTable" class="table table-hover table-sm align-middle mb-0" style="font-size:.85rem;">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Unit Number</th>
                        <th>Property</th>
                        <th>Landlord</th>
                        <th>Tenant</th>
                        <th>Rent</th>
                        <th>Deposit</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $unit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $unit->unit_number ?? '-' }}</td>
                        <td>{{ $unit->property->name ?? '-' }}</td>
                        <td>{{ $unit->property->landlord->name ?? '-' }}</td>
                        <td>{{ $unit->tenant->user->name ?? '-' }}</td>
                        <td>{{ number_format($unit->rent_amount ?? 0) }}</td>
                        <td>{{ number_format($unit->deposit_amount ?? 0) }}</td>
                        <td>
                            @if($unit->is_occupied)
                                <span class="badge bg-danger">Occupied</span>
                            @else
                                <span class="badge bg-success">Vacant</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light py-0 px-1 me-1 edit-btn"
                                data-id="{{ $unit->id }}"
                                data-number="{{ $unit->unit_number }}"
                                data-rent="{{ $unit->rent_amount }}"
                                data-deposit="{{ $unit->deposit_amount }}"
                                data-occupied="{{ $unit->is_occupied }}"
                                data-landlord="{{ $unit->property->landlord_id ?? '' }}"
                                data-property="{{ $unit->property_id }}">
                                <i class="bi bi-pencil-square text-warning fs-6"></i>
                            </button>
                            <form action="{{ route('admin.units.destroy', $unit->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light py-0 px-1" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash text-danger fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center">No Units Found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="unitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <form id="unitForm">
            @csrf
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Unit</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <input type="hidden" name="unit_id" id="unit_id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Landlord</label>
                        <select name="landlord_id" id="landlord_id" class="form-select select2 w-100" required>
                            <option value="">Select Landlord...</option>
                            @foreach($landlords as $landlord)
                                <option value="{{ $landlord->id }}">{{ $landlord->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 position-relative">
                        <label class="form-label fw-semibold">Property</label>
                        <select name="property_id" id="property_id" class="form-select select2 w-100" required disabled>
                            <option value="">Select Property...</option>
                        </select>
                        <div id="propertyLoader" class="spinner-border spinner-border-sm text-primary position-absolute end-0 top-50 translate-middle-y me-3 d-none" role="status"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Unit Number</label>
                        <input type="text" name="unit_number" id="unit_number" class="form-control" placeholder="e.g. A1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rent Amount</label>
                        <input type="number" name="rent_amount" id="rent_amount" class="form-control" placeholder="Enter rent amount" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deposit Amount</label>
                        <input type="number" name="deposit_amount" id="deposit_amount" class="form-control" placeholder="Enter deposit amount" required>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="is_occupied" id="is_occupied" >
                        <label class="form-check-label" for="is_occupied">Occupied</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="bi bi-check-circle"></i> Save
                    </button>
                </div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function() {
    // DataTable init
    $('#unitsTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthMenu: [5, 10, 25, 50],
        pageLength: 10,
        ordering: true,
        columnDefs: [{ orderable: false, targets: 8 }]
    });

    // Initialize Select2 inside modal
    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({ dropdownParent: $(this) });
    });

    // Load properties dynamically when landlord selected
    $('#landlord_id').on('change', function(){
        let id = $(this).val();
        let select = $('#property_id');
        select.prop('disabled', true).html('<option value="">Select Property...</option>');
        $('#propertyLoader').removeClass('d-none');

        if(id){
            $.get(`/admin/landlords/${id}/properties`, function(data){
                $('#propertyLoader').addClass('d-none');
                select.prop('disabled', false);
                if(data.length){
                    data.forEach(p => select.append(`<option value="${p.id}">${p.name}</option>`));
                } else {
                    select.append('<option value="">No properties found</option>');
                }
            }).fail(() => {
                $('#propertyLoader').addClass('d-none');
                Swal.fire({icon: 'error', title: 'Error', text: 'Failed to load properties', toast: true, position: 'top-end', timer: 2000, showConfirmButton: false});
            });
        } else { $('#propertyLoader').addClass('d-none'); }
    });

    // Add Unit button
    $('#addUnitBtn').click(function(){
        $('#unitModal .modal-dialog').removeClass('custom-modal-left custom-modal-right').addClass('custom-modal-center');
        $('#unitModal').modal('show');
    });

    // Edit button
    $('.edit-btn').click(function(){
        $('#unitModal .modal-title').html('<i class="bi bi-pencil-square"></i> Edit Unit');
        $('#unit_id').val($(this).data('id'));
        $('#unit_number').val($(this).data('number'));
        $('#rent_amount').val($(this).data('rent'));
        $('#deposit_amount').val($(this).data('deposit'));
        $('#is_occupied').prop('checked', $(this).data('occupied') == 1);
        $('#landlord_id').val($(this).data('landlord')).trigger('change');

        setTimeout(() => $('#property_id').val($(this).data('property')), 700);
        $('#unitModal .modal-dialog').removeClass('custom-modal-center custom-modal-right').addClass('custom-modal-left');
        $('#unitModal').modal('show');
    });

    // Reset modal
    $('#unitModal').on('hidden.bs.modal', function(){
        $('#unitForm')[0].reset();
        $('#unit_id').val('');
        $('#unitModal .modal-title').html('<i class="bi bi-plus-circle"></i> Add Unit');
        $('#property_id').prop('disabled', true).html('<option value="">Select Property...</option>');
        // 🔥 IMPORTANT FIX — i-uncheck checkbox kila modal inapofungwa
        $('#is_occupied').prop('checked', false);
    });

    // Save form (AJAX)
    $('#unitForm').submit(function(e){
        e.preventDefault();

        let formData = $(this).serializeArray();
        formData = formData.filter(f => f.name !== 'is_occupied');
        formData.push({name: 'is_occupied', value: $('#is_occupied').is(':checked') ? 1 : 0});

        const id = $('#unit_id').val();
        const url = id ? `/admin/units/${id}` : `/admin/units`;
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $.param(formData),
            success: function(){
                $('#unitModal').modal('hide');
                Swal.fire({icon: 'success', title: 'Saved!', toast: true, position: 'top-end', timer: 1500, showConfirmButton: false});
                location.reload();
            },
            error: function(xhr){
                let err = xhr.responseJSON?.message || 'Error saving unit';
                Swal.fire({icon: 'error', title: 'Error', text: err, toast: true, position: 'top-end', timer: 2000, showConfirmButton: false});
            }
        });
    });
});
</script>
@endsection
