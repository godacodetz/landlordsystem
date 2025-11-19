@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">

        {{-- Table Controls --}}
        <div class="d-flex justify-content-between align-items-center mt-2 mb-2 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <label class="mb-0 small text-muted">Show</label>
                <select id="entriesSelect" class="form-select form-select-sm" style="width:70px;">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
            <input id="searchInput" class="form-control form-control-sm" type="text" placeholder="Search lease..." style="width:150px;">
        </div>

        {{-- Leases Table --}}
        <div class="table-responsive p-2">
            <table id="leasesTable" class="table table-hover align-middle mb-0" style="font-size: .875rem;">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Property</th>
                        <th>Unit</th>
                        <th>Tenant</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Status</th>
                        <th>Rent (TZS)</th>
                        <th>Contract</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leases as $lease)
                    <tr id="leaseRow{{ $lease->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lease->property->name }}</td>
                        <td>{{ $lease->unit->unit_number ?? '-' }}</td>
                        <td>{{ optional($lease->tenant)->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($lease->start_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($lease->end_date)->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $lease->status=='active'?'success':($lease->status=='expired'?'warning':'danger') }}">
                                {{ ucfirst($lease->status) }}
                            </span>
                        </td>
                        <td>{{ number_format($lease->unit->rent_amount, 0) }}</td>
                        <td>
                            @if($lease->contract_file)
                                <a href="{{ asset('storage/'.$lease->contract_file) }}" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-file-earmark-text me-1 fs-6"></i> View
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td class="d-flex justify-content-center gap-1">
                            <a href="{{ route('landlord.leases.edit', $lease->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Duration">
                                <i class="bi bi-calendar-event fs-6"></i>
                            </a>
                            <a href="{{ route('landlord.leases.editUnit', $lease->id) }}" class="btn btn-sm btn-outline-secondary" title="Change Unit/Property">
                                <i class="bi bi-house fs-6"></i>
                            </a>
                            @if($lease->contract_file)
                            <a href="{{ asset('storage/'.$lease->contract_file) }}" target="_blank" class="btn btn-sm btn-outline-info" title="View Contract">
                                <i class="bi bi-file-earmark-text fs-6"></i>
                            </a>
                            @endif
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmTerminate{{ $lease->id }}" title="Terminate Lease">
                                <i class="bi bi-x-circle fs-6"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <nav class="mt-2">
            <ul id="pagination" class="pagination justify-content-end mb-0"></ul>
        </nav>
    </div>
</div>

{{-- ADD LEASE MODAL --}}
<div class="modal fade" id="addLeaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="addLeaseForm" action="{{ route('landlord.leases.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Lease</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-bold">Property</label>
                        <select name="property_id" id="propertySelect" class="form-select" required>
                            <option value="">-- Select Property --</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Unit</label>
                        <select name="unit_id" id="unitSelect" class="form-select" required>
                            <option value="">-- Select Unit --</option>
                        </select>
                        <small id="tenantInfo" class="text-muted"></small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Rent Amount (TZS)</label>
                        <input type="number" name="rent" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Upload Contract (PDF)</label>
                        <input type="file" name="contract_file" class="form-control" accept=".pdf">
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="saveLeaseBtn" class="btn btn-success">
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        <span class="btn-text">Save Lease</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- TERMINATION MODALS --}}
@foreach($leases as $lease)
@php $tenantBalance = $lease->calculateBalance(); @endphp
<div class="modal fade" id="confirmTerminate{{ $lease->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header {{ $tenantBalance > 0 ? 'bg-warning' : ($tenantBalance < 0 ? 'bg-info' : 'bg-danger') }} text-white">
                <h5 class="modal-title">
                    @if($tenantBalance > 0)
                        ⚠️ Tenant Owes Balance
                    @elseif($tenantBalance < 0)
                        ⚠️ Tenant Has Credit
                    @else
                        Confirm Termination
                    @endif
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Lease for <strong>{{ optional($lease->tenant)->name ?? '-' }}</strong> (Property: <strong>{{ $lease->property->name }}</strong>)</p>
                @if(abs(floatval($tenantBalance)) > 0.01)
                    <p class="{{ $tenantBalance > 0 ? 'text-danger' : 'text-info' }} fw-bold">
                        ⚠️ {{ $tenantBalance > 0 ? 'Cannot terminate. Tenant owes Tsh '.number_format($tenantBalance, 2) : 'Tenant has a credit of Tsh '.number_format(abs($tenantBalance), 2) }}.
                    </p>
                @else
                    <form class="terminateForm" data-lease-id="{{ $lease->id }}" action="{{ route('landlord.leases.destroy',$lease->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="mb-3 mt-2">
                            <label class="form-label">Reason for Termination</label>
                            <textarea name="termination_reason" class="form-control" rows="3" required placeholder="Enter reason"></textarea>
                        </div>
                        <div class="modal-footer p-0 pt-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger terminate-btn">
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                <span class="btn-text">Yes, Terminate</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- SCRIPTS --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function(){

    // Load units by property
    $('#propertySelect').on('change', function(){
        let propertyId = $(this).val();
        let unitSelect = $('#unitSelect');
        unitSelect.html('<option>Loading...</option>');
        if(propertyId){
            $.get('{{ route('get.units.by.property') }}', { property_id: propertyId }, function(response){
                unitSelect.empty().append('<option value="">-- Select Unit --</option>');
                response.units.forEach(u=>{
                    let occupiedText = u.is_occupied ? ' (Occupied)' : ' (Vacant)';
                    unitSelect.append(`<option value="${u.id}" data-tenant="${u.tenant_name || ''}">${u.unit_number}${occupiedText}</option>`);
                });
            });
        } else {
            unitSelect.html('<option value="">-- Select Unit --</option>');
        }
    });

    // Show tenant info
    $('#unitSelect').on('change', function(){
        let tenantName = $(this).find(':selected').data('tenant');
        $('#tenantInfo').html(tenantName ? `<span class='text-success'>Tenant: <strong>${tenantName}</strong></span>` : "<span class='text-muted'>No tenant assigned</span>");
    });

    // Add Lease AJAX
    $('#addLeaseForm').on('submit', function(e){
        e.preventDefault();
        let form = $(this);
        let btn = $('#saveLeaseBtn');
        btn.find('.btn-text').addClass('d-none');
        btn.find('.spinner-border').removeClass('d-none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res){
                btn.find('.btn-text').removeClass('d-none');
                btn.find('.spinner-border').addClass('d-none');
                $('#addLeaseModal').modal('hide');
                location.reload();
            },
            error: function(xhr){
                btn.find('.btn-text').removeClass('d-none');
                btn.find('.spinner-border').addClass('d-none');
                alert('Error: '+xhr.responseText);
            }
        });
    });

    // Terminate Lease AJAX
    $('.terminateForm').on('submit', function(e){
        e.preventDefault();
        let form = $(this);
        let btn = form.find('.terminate-btn');
        btn.find('.btn-text').addClass('d-none');
        btn.find('.spinner-border').removeClass('d-none');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(res){
                btn.find('.btn-text').removeClass('d-none');
                btn.find('.spinner-border').addClass('d-none');
                $('#confirmTerminate'+form.data('lease-id')).modal('hide');
                $('#leaseRow'+form.data('lease-id')).remove();
            },
            error: function(xhr){
                btn.find('.btn-text').removeClass('d-none');
                btn.find('.spinner-border').addClass('d-none');
                alert('Error: '+xhr.responseText);
            }
        });
    });

});
</script>

<style>
.table-white > :not(caption) > * > * { background-color:#fff; transition:.2s; }
.table-row:hover { background-color:#f8f9fa; cursor:pointer; }
.pagination .page-link {
    border-radius:50% !important;
    background-color:#0092ff;
    color:white;
    margin:0 2px;
    padding:.3rem .6rem;
}
.pagination .active .page-link {
    background-color:#006fcc;
}
</style>
@endsection
