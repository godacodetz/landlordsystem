{{-- resources/views/admin/config/index.blade.php --}}


@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* ===== Navbar Styling ===== */
.navbar {
    min-height: 2cm !important;
    padding-top: 0.25cm;
    padding-bottom: 0.25cm;
}
.avatar { width: 40px; height: 40px; object-fit: cover; }

/* ===== Nested dropdown (submenu) ===== */
.dropdown-submenu { position: relative; }
.dropdown-submenu > .dropdown-menu {
    position: absolute;
    top: 0;
    left: 100%;
    margin-left: .1rem;
    margin-right: .1rem;
    display: none;
    z-index: 1000;
    min-width: 10rem;
}
.dropdown-submenu .dropdown-menu.show { display: block; }

/* On small screens make the submenu static (stacked) */
@media (max-width: 767.98px) {
    .dropdown-submenu > .dropdown-menu {
        position: static;
        left: auto;
        top: auto;
        margin-left: 0;
    }
}

/* Table & UI */
.table th { background-color: #f8f9fa; font-weight: 600; }
.btn-sm i { font-size: 0.9rem; }

/* Toast */
.toast-container { position: fixed; top: 1rem; right: 1rem; z-index: 2000; }
.toast { background-color: #333; color: #fff; border-radius: 8px; }

/* Modal sizing tweaks */
#adminModal .modal-body { min-height: 220px; }
</style>

{{-- NAVBAR --}}
<nav class="navbar navbar-main navbar-expand-lg bg-white shadow-sm px-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <button class="btn btn-outline-secondary d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>

        {{-- Right side --}}
        <ul class="navbar-nav ms-auto align-items-center">

            {{-- Notifications --}}
            <li class="nav-item dropdown me-3">
                <a class="nav-link position-relative" href="#" id="notifToggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    @if(!empty($notifications) && $notifications->count() > 0)
                        <span class="badge bg-danger rounded-circle position-absolute" style="top:6px; right:6px; font-size:.6rem;">
                            {{ $notifications->count() }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" aria-labelledby="notifToggle" style="max-height:350px; overflow:auto;">
                    <li class="text-center text-muted small py-1">Notifications</li>
                    <hr class="my-1">
                    @forelse($notifications ?? [] as $note)
                        <li>
                            <a class="dropdown-item d-flex align-items-start py-2" href="{{ $note->link ?? '#' }}">
                                <div class="me-3 d-flex align-items-center justify-content-center rounded-circle text-white" 
                                     style="width:34px;height:34px;background:#6c757d;">
                                    <i class="bi bi-info-circle"></i>
                                </div>
                                <div>
                                    <div class="small fw-semibold">{{ $note->title ?? 'Notification' }}</div>
                                    <small class="text-muted">{{ $note->time_ago ?? '' }}</small>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="text-center text-muted py-3">No new notifications</li>
                    @endforelse
                </ul>
            </li>

            {{-- User & Configuration --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('assets/img/team-2.jpeg') }}" class="avatar rounded-circle me-2" alt="avatar">
                    <span class="fw-semibold">{{ auth()->user()->name }}</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userMenu">
                    <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>Profile</a></li>

                    @if(auth()->user()->role === 'admin')
                        {{-- Dropdown-submenu: custom logic will make this functional --}}
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#" id="configSubmenu">Configuration</a>
                            <ul class="dropdown-menu shadow">
                                {{-- replace route('admin.config.index') with actual route if different --}}
                                <li><a class="dropdown-item" href="{{ route('admin.config.index') ?? '#' }}"><i class="bi bi-gear me-2"></i>General Config</a></li>
                                {{-- example manage users route (replace if you have another route) --}}
                                <li><a class="dropdown-item" href=""><i class="bi bi-people me-2"></i>Manage Users</a></li>
                                <li><a class="dropdown-item" href=""><i class="bi bi-buildings me-2"></i>Properties</a></li>
                                <li><a class="dropdown-item" href=""><i class="bi bi-slash-circle me-2"></i>Blocked Users</a></li>
                                <li><a class="dropdown-item" href=""><i class="bi bi-recycle me-2"></i>Recycle Bin</a></li>
                            </ul>
                        </li>
                    @endif

                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</nav>

{{-- PAGE CONTENT (Landlord Configuration) --}}
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold"><i class="bi bi-gear me-2 text-primary"></i>Landlord Configuration</h4>
        <button class="btn btn-success shadow-sm" id="addLandlordBtn"><i class="bi bi-plus-circle me-2"></i>New Landlord</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:48px">#</th>
                        <th>Name</th>
                        <th>Business</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Subscription Ends</th>
                        <th class="text-center" style="width:180px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($landlords as $index => $landlord)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $landlord->name }}</td>
                        <td>{{ $landlord->busness_name }}</td>
                        <td>{{ $landlord->email }}</td>
                        <td>
                            <span class="badge bg-{{ $landlord->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($landlord->status) }}
                            </span>
                        </td>
                        <td>{{ $landlord->subscription_ends_at?->format('d M Y') ?? 'N/A' }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary editLandlord" data-id="{{ $landlord->id }}" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-warning blockLandlord" data-id="{{ $landlord->id }}" title="Block/Unblock">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                            <button class="btn btn-sm btn-info setSubscription" data-id="{{ $landlord->id }}" title="Set Subscription">
                                <i class="bi bi-clock-history"></i>
                            </button>
                            <button class="btn btn-sm btn-secondary restoreLandlord" data-id="{{ $landlord->id }}" title="Restore">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No landlords found</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{-- You can add pagination controls here if needed --}}
        </div>
    </div>
</div>

{{-- Modal for create/edit/subscription --}}
<div class="modal fade" id="adminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header  text-dark">
                <h5 class="modal-title">Modal</h5>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-4" id="adminModalContent">
                <div class="text-center text-muted">
                    <div class="spinner-border" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Toast for feedback --}}
<div class="toast-container">
    <div class="toast align-items-center text-bg-dark border-0" id="actionToast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-dark me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize bootstrap dropdowns
    document.querySelectorAll('.dropdown-toggle').forEach(function(element){
        // Avoid double-init on nested toggles which are used only for submenu toggling
        if (!element.dataset.bsToggleInitialized) {
            new bootstrap.Dropdown(element);
            element.dataset.bsToggleInitialized = true;
        }
    });

    // Make dropdown-submenu toggles work (both desktop and mobile)
    document.querySelectorAll('.dropdown-submenu > .dropdown-toggle').forEach(function(toggle){
        toggle.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();

            const submenu = toggle.nextElementSibling;
            // close other open submenus at same level
            const parentMenu = toggle.closest('.dropdown-menu');
            parentMenu && parentMenu.querySelectorAll(':scope > .dropdown-submenu > .dropdown-menu.show').forEach(function(open){
                if (open !== submenu) open.classList.remove('show');
            });

            submenu.classList.toggle('show');

            // also set aria-expanded for accessibility
            const expanded = submenu.classList.contains('show');
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    });

    // Hide any submenus when parent dropdown closes
    document.querySelectorAll('.dropdown').forEach(function(drop){
        drop.addEventListener('hide.bs.dropdown', function(){
            drop.querySelectorAll('.dropdown-menu.show').forEach(function(open){
                open.classList.remove('show');
            });
        });
    });

    // Sidebar toggle — keep your earlier behaviour
    document.getElementById('sidebarToggle')?.addEventListener('click', function(){
        document.body.classList.toggle('g-sidenav-pinned');
    });

    // Modal load examples (create/edit/subscription) - use your routes
    const adminModal = new bootstrap.Modal(document.getElementById('adminModal'));
    $('#addLandlordBtn').click(function(){
        $('#adminModal .modal-title').text('Create Landlord');
        $('#adminModalContent').html('<div class="text-center text-muted"><div class="spinner-border" role="status"></div></div>');
        adminModal.show();
        // load form via AJAX - replace route if necessary
        $.get("{{ route('admin.config.create') }}").done(function(html){
            $('#adminModalContent').html(html);
        }).fail(function(){
            $('#adminModalContent').html('<div class="text-danger text-center">Failed to load form.</div>');
        });
    });

    $('.editLandlord').click(function(){
        const id = $(this).data('id');
        $('#adminModal .modal-title').text('Edit Landlord');
        $('#adminModalContent').html('<div class="text-center text-muted"><div class="spinner-border" role="status"></div></div>');
        adminModal.show();
        $.get(`/admin/config/${id}/edit`).done(function(html){
            $('#adminModalContent').html(html);
        }).fail(function(){
            $('#adminModalContent').html('<div class="text-danger text-center">Failed to load.</div>');
        });
    });

    // Block/restore example (ajax), ensure routes exist server-side
    $('.blockLandlord').click(function(){
        if(!confirm('Block/Unblock this landlord?')) return;
        const id = $(this).data('id');
        $.post(`/admin/config/${id}/block`, {_token: "{{ csrf_token() }}"})
            .done(function(res){ showToast(res.success || 'Done'); setTimeout(()=> location.reload(),800); })
            .fail(()=> showToast('Request failed'));
    });

    $('.restoreLandlord').click(function(){
        if(!confirm('Restore this landlord?')) return;
        const id = $(this).data('id');
        $.post(`/admin/config/${id}/restore`, {_token: "{{ csrf_token() }}"})
            .done(function(res){ showToast(res.success || 'Restored'); setTimeout(()=> location.reload(),800); })
            .fail(()=> showToast('Request failed'));
    });

    // Toast helper
    const toastEl = document.getElementById('actionToast');
    const bsToast = new bootstrap.Toast(toastEl);
    function showToast(message){
        $('#actionToast .toast-body').text(message);
        bsToast.show();
    }
});
</script>
