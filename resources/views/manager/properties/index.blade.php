@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
   <div class="card shadow-sm border-0">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="mb-2 mb-md-0"><i class="bi bi-building"></i> Properties List</h5>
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
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search properties..." style="width:200px;">
            </div>
        </div>

        <div class="table-responsive p-3">
            <table id="propertiesTable" class="table table-hover table-sm align-middle text-center">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th>#</th>
                        <th>Property Name</th>
                        <th>Max Units</th>
                        <th>Total Units</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($properties as $property)
                    <tr class="table-row">
                        <td></td>
                        <td>{{ $property->name }}</td>
                        <td>{{ $property->max_units }}</td>
                        <td>{{ $property->units_count }}</td>
                        <td>{{ $property->location }}</td>
                        <td>
                            <a href="{{ route('manager.properties.show', $property->id) }}" class="btn btn-sm btn-outline-secondary me-1" style="border:none;" data-bs-toggle="tooltip" title="View Property">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-primary view-units" style="border:none;" data-id="{{ $property->id }}" data-bs-toggle="tooltip" title="Quick Units">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $properties->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Units Modal -->
<div class="modal fade" id="unitsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-house"></i> Property Units</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="loadingSpinner" class="text-center py-4" style="display:none;">
          <div class="spinner-border text-primary" role="status"></div>
          <p class="mt-2">Loading units...</p>
        </div>
        <table class="table table-sm table-hover text-center">
          <thead class="table-light small">
            <tr>
              <th>#</th>
              <th>Unit Name</th>
              <th>Status</th>
              <th>Tenant</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="unitsTableBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Tenant Info Modal -->
<div class="modal fade" id="tenantModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title"><i class="bi bi-person"></i> Tenant Info</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="tenantModalBody">
        <!-- Content will load here -->
      </div>
    </div>
  </div>
</div>

<script>
const searchInput = document.getElementById('searchInput');
const entriesSelect = document.getElementById('entriesSelect');
const rows = Array.from(document.querySelectorAll('#propertiesTable tbody tr'));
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
    filtered.slice(start, end).forEach((r,index)=>{
        r.style.display = '';
        r.cells[0].textContent = start + index + 1; // row #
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

// Units Modal
document.querySelectorAll('.view-units').forEach(btn=>{
    btn.addEventListener('click', function(){
        let propertyId = this.dataset.id;
        let spinner = document.getElementById('loadingSpinner');
        spinner.style.display = 'block';
        let tbody = document.getElementById('unitsTableBody');
        tbody.innerHTML = '';
        fetch(`/manager/properties/${propertyId}/units`)
        .then(res => res.json())
        .then(units => {
            spinner.style.display = 'none';
            units.forEach((u,i)=>{
                let statusClass = u.status === 'maintenance' ? 'bg-danger text-white' :
                                  u.status === 'occupied' ? 'bg-success text-white' :
                                  u.status === 'vacant' ? 'bg-warning text-dark' : 'bg-secondary text-white';
                tbody.innerHTML += `
                    <tr>
                        <td>${i+1}</td>
                        <td>${u.name}</td>
                        <td><span class="badge ${statusClass}">${u.status.charAt(0).toUpperCase() + u.status.slice(1)}</span></td>
                        <td>${u.tenant ? u.tenant.name : 'No tenant'}</td>
                        <td>
                          <button class="btn btn-sm btn-outline-info" onclick="viewTenant(${u.id})" style="border:none;">
                            <i class="bi bi-person"></i>
                          </button>
                        </td>
                    </tr>
                `;
            });
            new bootstrap.Modal(document.getElementById('unitsModal')).show();
        });
    });
});

function viewTenant(unitId){
    fetch(`/manager/units/${unitId}/tenant`)
    .then(res => res.json())
    .then(tenant => {
        let tenantBody = document.getElementById('tenantModalBody');
        if(!tenant){
            tenantBody.innerHTML = `<div class="text-center py-3">No tenant in this unit.</div>`;
        }else{
            tenantBody.innerHTML = `
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item"><strong>Name:</strong> ${tenant.name}</li>
                    <li class="list-group-item"><strong>Phone:</strong> ${tenant.phone ?? 'N/A'}</li>
                    <li class="list-group-item"><strong>Email:</strong> ${tenant.email ?? 'N/A'}</li>
                </ul>
            `;
        }
        new bootstrap.Modal(document.getElementById('tenantModal')).show();
    });
}
</script>

<style>
.form-select-sm { padding:.25rem .35rem; font-size:.85rem; }
.form-control-sm { padding:.25rem .35rem; font-size:.85rem; }
.btn-outline-secondary, .btn-outline-primary, .btn-outline-info { border:none; padding:.25rem .5rem; font-size:.8rem; }
.table-sm td, .table-sm th { padding:.3rem .5rem; font-size:.85rem; }
</style>
@endsection
