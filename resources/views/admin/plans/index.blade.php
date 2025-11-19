@extends('layouts.app')

@section('content')
<!-- CSS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<style>
/* Modal slide animations */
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

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-3">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-tags"></i> Subscription Plans</h5>
            <button class="btn btn-primary btn-sm" id="addBtn">
                <i class="bi bi-plus-circle"></i> Add Plan
            </button>
        </div>

        <div class="card-body">
            <table id="plansTable" class="table table-hover table-sm align-middle mb-0">
                <thead class="bg-light text-secondary text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Description</th>
                        <th>Landlords Paid</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plans as $index => $plan)
                    <tr>
                        <td>{{ $plans->firstItem() + $index }}</td>
                        <td>{{ $plan->name }}</td>
                        <td>Tsh {{ number_format($plan->price,2) }}</td>
                        <td>{{ $plan->duration }} days</td>
                        <td>{{ $plan->description }}</td>
                        <td>{{ \App\Models\Payments::where('plan_id',$plan->id)->distinct('landlord_id')->count('landlord_id') }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light py-0 px-1 me-1 editBtn"
                                data-id="{{ $plan->id }}"
                                data-name="{{ $plan->name }}"
                                data-price="{{ $plan->price }}"
                                data-duration="{{ $plan->duration }}"
                                data-description="{{ $plan->description }}">
                                <i class="bi bi-pencil-square text-warning fs-6"></i>
                            </button>

                            <form action="{{ route('admin.plans.destroy',$plan->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-light py-0 px-1 deleteBtn"
                                    type="button"
                                    data-name="{{ $plan->name }}">
                                    <i class="bi bi-trash text-danger fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $plans->links() }}
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}
<div class="modal fade" id="planModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="planForm">
                @csrf
                <input type="hidden" name="id" id="plan_id">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Plan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-4 py-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Plan Name</label>
                        <input type="text" name="name" id="plan_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="number" name="price" id="plan_price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Duration (days)</label>
                        <input type="number" name="duration" id="plan_duration" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="plan_description" class="form-control"></textarea>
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
            </form>
        </div>
    </div>
</div>

<script>
$(function() {
    $('#plansTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthMenu: [5, 10, 25, 50],
        pageLength: 10,
        ordering: true,
        columnDefs: [{ orderable: false, targets: 6 }]
    });

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Add Plan
    $('#addBtn').click(function(){
        $('#planForm')[0].reset();
        $('#plan_id').val('');
        $('#planModal .modal-title').html('<i class="bi bi-plus-circle"></i> Add Plan');
        $('#planModal .modal-dialog').removeClass('custom-modal-left custom-modal-right').addClass('custom-modal-center');
        $('#planModal').modal('show');
    });

    // Edit Plan
    $('.editBtn').click(function(){
        $('#plan_id').val($(this).data('id'));
        $('#plan_name').val($(this).data('name'));
        $('#plan_price').val($(this).data('price'));
        $('#plan_duration').val($(this).data('duration'));
        $('#plan_description').val($(this).data('description'));

        $('#planModal .modal-title').html('<i class="bi bi-pencil-square"></i> Edit Plan');
        $('#planModal .modal-dialog').removeClass('custom-modal-center custom-modal-right').addClass('custom-modal-left');
        $('#planModal').modal('show');
    });

    // Reset modal
    $('#planModal').on('hidden.bs.modal', function(){
        $('#planForm')[0].reset();
        $('#plan_id').val('');
        $('#planModal .modal-title').html('<i class="bi bi-plus-circle"></i> Add Plan');
    });

    // Submit Add/Edit
    $('#planForm').submit(function(e){
        e.preventDefault();
        let id = $('#plan_id').val();
        let formData = $(this).serializeArray();

        if(id) formData.push({name: "_method", value: "PUT"});

        $.ajax({
            url: id ? `/admin/plans/${id}` : `/admin/plans`,
            type: 'POST',
            data: $.param(formData),
            success: function(){
                $('#planModal').modal('hide');
                Swal.fire({icon:'success', title:'Saved!', toast:true, position:'top-end', timer:1500, showConfirmButton:false});
                location.reload();
            },
            error: function(xhr){
                Swal.fire({icon:'error', title:'Error', text: xhr.responseJSON?.message || 'Error saving plan', toast:true, position:'top-end', timer:2000, showConfirmButton:false});
            }
        });
    });

    // Delete Plan
    $('.deleteBtn').click(function(){
        let name = $(this).data('name');
        let form = $(this).closest('form');
        Swal.fire({
            title:'Delete Plan?',
            text:'Are you sure you want to delete ' + name + '?',
            icon:'warning',
            showCancelButton:true,
            confirmButtonText:'Yes, Delete',
            cancelButtonText:'Cancel'
        }).then((result)=>{
            if(result.isConfirmed) form.submit();
        });
    });
});
</script>
@endsection
