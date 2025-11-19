@php
    $routeName = Route::currentRouteName() ?? '';
    $segments = explode('.', $routeName);

    $segmentToName = fn($s) => match($s) {
        'dashboard' => 'Dashboard',
        'index' => 'List',
        'create' => 'Create',
        'edit' => 'Edit',
        'show' => 'View',
        'units' => 'Units',
        'tenants' => 'Tenants',
        'properties' => 'Properties',
        'payments' => 'Payments',
        'leases' => 'Leases',
        'invoices' => 'Invoices',
        'plans' => 'Plans',
        default => ucfirst(str_replace('-', ' ', $s))
    };

    $friendlySegments = array_map($segmentToName, $segments);
    $pageTitle = end($friendlySegments);
@endphp

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-2 border-radius-xl">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        {{-- LEFT SECTION --}}
        <div class="d-flex align-items-center gap-3">

            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 bg-transparent p-0 small align-items-center">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">
                            <i class="fa fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">{{ $pageTitle }}</li>
                </ol>
            </nav>

            {{-- Page Title --}}
            <h6 class="fw-bold mb-0 text-dark">{{ $pageTitle }}</h6>
        </div>

        {{-- RIGHT SECTION (Notifications + User Menu) --}}
        <ul class="navbar-nav ms-auto align-items-center">

            {{-- 🔔 Notifications --}}
            <li class="nav-item dropdown me-3">
                <a class="nav-link position-relative" href="#" id="notificationsDropdown" data-bs-toggle="dropdown">
                    <i class="fa fa-bell fa-lg text-secondary"></i>
                    @if(!empty($notifications) && $notifications->count() > 0)
                        <span class="badge bg-danger rounded-circle position-absolute top-0 start-100 translate-middle p-1">
                            {{ $notifications->count() }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="max-height: 350px; overflow-y: auto; width: 300px;">
                    <li class="text-center text-muted small py-1">Notifications</li>
                    <hr class="my-1">
                    @forelse($notifications ?? [] as $notification)
                        <li>
                            <a class="dropdown-item d-flex align-items-start py-2" href="{{ $notification->link ?? '#' }}">
                                <div class="avatar avatar-sm me-3 d-flex align-items-center justify-content-center
                                    bg-gradient-{{ $notification->type === 'warning' ? 'warning' : ($notification->type === 'success' ? 'success' : 'secondary') }} text-white rounded-circle">
                                    <i class="fa {{ $notification->icon ?? 'fa-info-circle' }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="text-sm fw-semibold mb-0">{{ $notification->title }}</h6>
                                    <p class="text-xs text-secondary mb-0">
                                        <i class="fa fa-clock me-1"></i>{{ $notification->time_ago }}
                                    </p>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="text-center text-muted py-3">No new notifications</li>
                    @endforelse
                </ul>
            </li>

            {{-- 👤 User Account --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="accountDropdown" data-bs-toggle="dropdown">
                    <img src="{{ asset('assets/img/team-2.jpeg') }}" class="avatar avatar-sm rounded-circle me-2">
                    <span class="fw-semibold text-dark d-none d-md-inline">{{ auth()->check() ? auth()->user()->name : 'Guest' }}</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 230px;">
                    <li class="dropdown-header text-center py-2">
                        <strong>{{ auth()->check() ? auth()->user()->name : 'Guest' }}</strong><br>
                        <small class="text-muted">{{ auth()->check() ? auth()->user()->email : '' }}</small>
                    </li>
                    <hr class="my-1">
                    <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fa fa-user me-2 text-primary"></i> Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fa fa-cog me-2 text-secondary"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</nav>

<style>
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #6c757d;
        font-weight: 600;
        padding: 0 0.3rem;
    }
</style>
