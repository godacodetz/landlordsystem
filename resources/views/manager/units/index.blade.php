@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0 text-primary fw-bold">
                <i class="bi bi-house-door-fill me-1"></i> All Units
            </h6>
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <label class="mb-0 small text-muted">Show</label>
                <select id="entriesSelect" class="form-select form-select-sm" style="width:70px;">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <input type="text" id="unitSearch" class="form-control form-control-sm" placeholder="🔍 Search unit..." style="width:200px;">
            </div>
        </div>

        @if($units->count())
        <div class="table-responsive p-2">         
            <table class="table table-hover align-middle mb-0" style="font-size: .875rem;" id="unitsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Unit Number</th>
                        <th>Property</th>
                        <th>Location</th>
                        <th>Rent Amount</th>
                        <th>Deposit Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($units as $unit)
                        @php
                            $tenantName   = $unit->tenant?->user?->name ?? null;
                        @endphp
                        <tr>
                            <td></td>
                            <td class="unit-name">{{ $unit->unit_number }}</td>
                            <td class="unit-property">{{ $unit->property->name ?? 'No Property' }}</td>
                            <td class="unit-location">{{ $unit->property->location ?? '-' }}</td>
                            <td class="unit-rent">{{ number_format($unit->rent_amount,2) }} TZS</td>
                            <td class="unit-deposit">{{ number_format($unit->deposit_amount,2) }} TZS</td>
                            <td class="unit-actions">
                                <!-- 3 dots dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical fs-6"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ url('units.edit',$unit->id) }}"><i class="bi bi-pencil "></i> Edit Unit</a></li>
                                        @if(!$tenantName)
                                            <li><a class="dropdown-item" href="{{ url('units.assignTenant',$unit->id) }}"><i class="bi bi-person-plus"></i> Assign Tenant</a></li>
                                        @else
                                            <li><a class="dropdown-item" href="{{ url('units.changeTenant',$unit->id) }}"><i class="bi bi-arrow-repeat"></i> Change Tenant</a></li>
                                        @endif
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#historyModal{{ $unit->id }}">
                                                <i class="bi bi-clock-history"></i> View History
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal ya history -->
                        <div class="modal fade" id="historyModal{{ $unit->id }}" tabindex="-1" aria-labelledby="historyModalLabel{{ $unit->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="historyModalLabel{{ $unit->id }}">
                                            <i class="bi bi-clock-history"></i> Tenants History for {{ $unit->unit_number }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if($unit->tenantHistories && $unit->tenantHistories->count())
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Tenant Name</th>
                                                        <th>Start Date</th>
                                                        <th>End Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($unit->tenantHistories as $index=>$history)
                                                    <tr>
                                                        <td>{{ $index+1 }}</td>
                                                        <td>{{ $history->tenant->user->name ?? '-' }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($history->start_date)->format('d-m-Y') }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($history->end_date)->format('d-m-Y') }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <p class="text-muted">No history found for this unit.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <nav>
                <ul class="pagination pagination-sm" id="pagination"></ul>
            </nav>
        </div>
        @else
        <div class="alert alert-info text-center py-4">
            <i class="fas fa-info-circle me-2"></i>No units found.
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('unitSearch');
    const entriesSelect = document.getElementById('entriesSelect');
    const rows = Array.from(document.querySelectorAll('#unitsTable tbody tr'));
    const pagination = document.getElementById('pagination');
    let currentPage = 1;

    function renderTable() {
        const filter = searchInput.value.toLowerCase();
        const perPage = parseInt(entriesSelect.value);

        // Filter rows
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

        pagination.innerHTML = '';
        for(let i=1; i<=totalPages; i++){
            const li = document.createElement('li');
            li.className = 'page-item ' + (i===currentPage ? 'active' : '');
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.addEventListener('click', function(e){
                e.preventDefault();
                currentPage = i;
                renderTable();
            });
            pagination.appendChild(li);
        }
    }

    searchInput.addEventListener('input', ()=>{ currentPage=1; renderTable(); });
    entriesSelect.addEventListener('change', ()=>{ currentPage=1; renderTable(); });

    renderTable();
});
</script>

<style>
.table-sm td, .table-sm th { padding: .3rem .5rem; font-size: .85rem; }
.form-select-sm, .form-control-sm { padding: .25rem .35rem; font-size: .85rem; }
.btn-sm { padding: .25rem .5rem; font-size: .8rem; }

/* pagination custom color */
.pagination .page-link {
  color: #27ccf5;
  border: 1px solid #27ccf5;
}
.pagination .page-link:hover {
  background-color: #27ccf5;
  color: #fff;
}
.pagination .active .page-link {
  background-color: #27ccf5;
  border-color: #27ccf5;
  color: #fff;
}
</style>
@endsection
