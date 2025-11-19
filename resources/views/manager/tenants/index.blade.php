@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="mb-2 mb-md-0"><i class="bi bi-people"></i> Tenants List</h5>
        </div>

        {{-- Table Controls --}}
        <div class="d-flex justify-content-between align-items-center mt-2 mb-2 flex-wrap px-3">
            <div class="d-flex align-items-center gap-2">
                <label class="me-2 mb-0 small text-muted">Show</label>
                <select id="entriesSelect" class="form-select form-select-sm" style="width:70px;">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
            <div>
                <input type="text" id="tenantSearch" class="form-control form-control-sm" placeholder="🔍 Search tenant, phone or property..." style="width:200px;">
            </div>
        </div>

        <div class="table-responsive p-3">
            <table class="table table-hover table-sm align-middle text-center" id="tenantsTable">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>#</th>
                        <th class="tenant-name">Tenant Name</th>
                        <th class="tenant-phone">Phone</th>
                        <th class="tenant-email">Email</th>
                        <th class="unit-name">Unit</th>
                        <th class="property-name">Property</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($units as $unit)
                    <tr class="table-row">
                        <td></td>
                        <td class="tenant-name">{{ $unit->tenant->user->name ?? 'N/A' }}</td>
                        <td class="tenant-phone">{{ $unit->tenant->user->phone ?? 'N/A' }}</td>
                        <td class="tenant-email">{{ $unit->tenant->user->email ?? 'N/A' }}</td>
                        <td class="unit-name">{{ $unit->unit_number }}</td>
                        <td class="property-name">{{ $unit->property->name ?? 'N/A' }}</td>
                        <td>
                            @if($unit->tenant)
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('manager.tenants.show', $unit->tenant->user_id) }}"><i class="bi bi-eye"></i> View Tenant</a></li>
                                    <li><a class="dropdown-item" href="{{ route('manager.tenants.edit', $unit->tenant->user_id) }}"><i class="bi bi-pencil-square"></i> Edit Tenant Info</a></li>
                                    <li><a class="dropdown-item" href="{{ route('manager.tenants.payments', $unit->tenant->user_id) }}"><i class="bi bi-cash-stack"></i> View Payments</a></li>
                                    
                                    {{-- Hidden terminate form --}}
                                    <form id="terminateForm{{ $unit->tenant->user_id }}" action="{{ route('manager.tenants.terminate', $unit->tenant->user_id) }}" method="POST" style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <li>
                                        <button class="dropdown-item text-danger terminate-btn" 
                                                data-tenant-id="{{ $unit->tenant->user_id }}" 
                                                data-balance="{{ $unit->tenant->balance ?? 0 }}">
                                            <i class="bi bi-x-circle"></i> Terminate Lease
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            @else
                                <em class="text-muted">No tenant</em>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    @if($units->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">No tenants found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $units->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- Terminate Modal --}}
<div class="modal fade" id="terminateModal" tabindex="-1" aria-labelledby="terminateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="terminateModalLabel">Terminate Lease</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="terminateModalBody">
        Are you sure you want to terminate this lease?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger btn-sm" id="confirmTerminateBtn">Terminate</button>
      </div>
    </div>
  </div>
</div>

<script>
const searchInput = document.getElementById('tenantSearch');
const entriesSelect = document.getElementById('entriesSelect');
const rows = Array.from(document.querySelectorAll('#tenantsTable tbody tr'));
let currentPage = 1;

function renderTable() {
    const filter = searchInput.value.toLowerCase();
    const perPage = parseInt(entriesSelect.value);

    const filtered = rows.filter(r => r.textContent.toLowerCase().includes(filter));

    const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
    if(currentPage > totalPages) currentPage = totalPages;

    rows.forEach(r => r.style.display = 'none');

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;
    filtered.slice(start, end).forEach((r, index) => {
        r.style.display = '';
        r.cells[0].textContent = start + index + 1;
    });
}

searchInput.addEventListener('input', ()=>{ currentPage=1; renderTable(); });
entriesSelect.addEventListener('change', ()=>{ currentPage=1; renderTable(); });

renderTable();

// Tooltips
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el=>{
    new bootstrap.Tooltip(el);
});

// Hover shadow
document.querySelectorAll('.table-row').forEach(row=>{
    row.addEventListener('mouseenter', ()=>row.classList.add('shadow-sm'));
    row.addEventListener('mouseleave', ()=>row.classList.remove('shadow-sm'));
});

// Terminate modal logic
const terminateBtns = document.querySelectorAll('.terminate-btn');
let currentTenantId = null;

terminateBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        currentTenantId = btn.dataset.tenantId;
        const balance = parseFloat(btn.dataset.balance);
        const modalBody = document.getElementById('terminateModalBody');
        const confirmBtn = document.getElementById('confirmTerminateBtn');

        if(balance > 0) {
            modalBody.innerHTML = `<span class="text-danger">Cannot terminate lease! Tenant has an outstanding balance of $${balance.toFixed(2)}</span>`;
            confirmBtn.style.display = 'none';
        } else {
            modalBody.innerHTML = 'Tenant has no outstanding balance. Are you sure you want to terminate this lease?';
            confirmBtn.style.display = 'inline-block';
        }

        const terminateModal = new bootstrap.Modal(document.getElementById('terminateModal'));
        terminateModal.show();
    });
});

document.getElementById('confirmTerminateBtn').addEventListener('click', () => {
    if(currentTenantId) {
        document.getElementById(`terminateForm${currentTenantId}`).submit();
    }
});
</script>

<style>
.table-sm td, .table-sm th {
    padding: 0.2rem 0.4rem;
    font-size: 0.8rem;
    vertical-align: middle;
}

.form-control-sm, .form-select-sm {
    padding: 0.2rem 0.4rem;
    font-size: 0.8rem;
}

.btn-sm {
    padding: 0.2rem 0.4rem;
    font-size: 0.75rem;
}
</style>
@endsection
