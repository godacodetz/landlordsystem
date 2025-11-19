@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    {{-- Stats --}}
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header p-3 pt-2 d-flex justify-content-between align-items-center">
                    <div class="icon icon-shape bg-gradient-dark text-white text-center border-radius-md">
                        <i class="material-icons opacity-10">house</i>
                    </div>
                    <div class="text-end">
                        <p class="text-sm mb-0 text-capitalize">This Month</p>
                        <h4 class="mb-0">TZS {{ number_format($thisMonthRevenue, 2) }}</h4>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <small class="mb-0">
                        <span class="{{ $revenueChange >= 0 ? 'text-success' : 'text-danger' }} text-sm font-weight-bolder">
                            {{ $revenueChange }}%
                        </span> compared to last month
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header p-3 pt-2 d-flex justify-content-between align-items-center">
                    <div class="icon icon-shape bg-gradient-primary text-white text-center border-radius-md">
                        <i class="material-icons opacity-10">person</i>
                    </div>
                    <div class="text-end">
                        <p class="text-sm mb-0">Total Tenants</p>
                        <h4 class="mb-0">{{ $tenantsCount }}</h4>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <small>Active tenants registered</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header p-3 pt-2 d-flex justify-content-between align-items-center">
                    <div class="icon icon-shape bg-gradient-success text-white text-center border-radius-md">
                        <i class="material-icons opacity-10">apartment</i>
                    </div>
                    <div class="text-end">
                        <p class="text-sm mb-0">Properties</p>
                        <h4 class="mb-0">{{ $properties->count() }}</h4>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <small>Properties under your management</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header p-3 pt-2 d-flex justify-content-between align-items-center">
                    <div class="icon icon-shape bg-gradient-info text-white text-center border-radius-md">
                        <i class="material-icons opacity-10">money</i>
                    </div>
                    <div class="text-end">
                        <p class="text-sm mb-0">Total Revenue</p>
                        <h4 class="mb-0">TZS {{ number_format($totalRevenue, 2) }}</h4>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <small>Overall collected</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Profit & Expenses --}}
    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h6 class="mb-2">Total Expenses</h6>
                <h5 class="text-danger">TZS {{ number_format($totalExpenses, 2) }}</h5>
                <div class="progress mt-2">
                    @php
                        $percentage = $totalRevenue > 0 ? ($totalExpenses / $totalRevenue) * 100 : 0;
                    @endphp
                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percentage }}%"></div>
                </div>
                <small>{{ round($percentage, 1) }}% of total revenue</small>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h6 class="mb-2">Profit / Loss</h6>
                <h5 class="{{ $profitOrLoss >= 0 ? 'text-success' : 'text-danger' }}">
                    TZS {{ number_format($profitOrLoss, 2) }}
                </h5>
                <div class="progress mt-2">
                    @php
                        $percentage1 = $totalRevenue > 0 ? ($profitOrLoss / $totalRevenue) * 100 : 0;
                    @endphp
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $percentage1 }}%"></div>
                </div>
                <small>{{ round($percentage1, 1) }}% of total profit</small>
            </div>
        </div>
    </div>

    {{-- Properties Table --}}
    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Your Properties</h6>
                    <a href="{{ route('landlord.properties.index') }}" class="btn btn-sm btn-dark">View All</a>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0 table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th class="text-center">Tenants</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($properties as $property)
                                    <tr>
                                        <td>{{ $property->name }}</td>
                                        <td>{{ $property->location ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $property->tenants->count() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No properties yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notifications --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header pb-0">
                    <h6>System Notifications</h6>
                </div>
                <div class="card-body p-3">
                    <div class="timeline timeline-one-side">
                        @forelse($notifications as $note)
                            <div class="timeline-block mb-3">
                                <span class="timeline-step">
                                    <i class="material-icons text-{{ $note->type ?? 'info' }} text-gradient">notifications</i>
                                </span>
                                <div class="timeline-content">
                                    <h6 class="text-dark text-sm font-weight-bold mb-0">{{ $note->title }}</h6>
                                    <p class="text-secondary text-xs mt-1 mb-0">{{ $note->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted">No notifications yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Leases Table with months remaining --}}
    {{-- Leases Table (Expiring Soon Only) --}}
<div class="row mt-4">
    <div class="col-lg-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Leases Expiring Soon</h6>
            </div>
            <div class="card-body px-0 pb-2">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0 table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>Property</th>
                                <th>Tenant</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $hasExpiring = false; @endphp

                        @forelse($leases as $lease)
                        @php
                        $now = \Carbon\Carbon::now();
                        $endDate = \Carbon\Carbon::parse($lease->end_date);
        
                        // jumlisha siku zilizobaki kama integer
                        $daysRemaining = floor($now->diffInDays($endDate, false));
        
                        if ($daysRemaining <= 60) { // leases karibu kuisha
                            $hasExpiring = true;
            
                            if ($daysRemaining < 0) {
                                 $statusClass = 'badge bg-danger';
                                 $remainingText = abs($daysRemaining) . ' days ago';
                                } else {
                                    $statusClass = $daysRemaining <= 30 ? 'badge text-dark ' : 'badge  text-dark';
                
                                    if ($daysRemaining < 30) {
                                        $remainingText = $daysRemaining . ' ' . \Illuminate\Support\Str::plural('day', $daysRemaining);
                                    } else {
                                         $months = floor($daysRemaining / 30);
                                         $days = $daysRemaining % 30;
                                         $parts = [];
                                         if ($months > 0) {
                                            $parts[] = $months . ' ' . \Illuminate\Support\Str::plural('month', $months);
                                        }
                                        if ($days > 0) {
                                            $parts[] = $days . ' ' . \Illuminate\Support\Str::plural('day', $days);
                                        }
                                        $remainingText = implode(' and ', $parts);
                                    }
                                }
                                @endphp
                                <tr>
                                    <td>{{ optional($lease->property)->name ?? '-' }}</td>
                                    <td>{{ optional($lease->tenant)->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($lease->start_date)->format('d M Y') }}</td>
                                    <td>{{ $endDate->format('d M Y') }}</td>
                                    <td><span class="{{ $statusClass }}">{{ $remainingText }}</span></td>
                                </tr>
                                @php } @endphp
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No leases found.</td>
                                </tr>
                                @endforelse
                                @if(!$hasExpiring)
                                <tr>
                                    <td colspan="5" class="text-center text-success fw-bold">
                                        🎉 All leases are valid for more than 2 months!
                                    </td>
                                </tr>
                                @endif

                                          
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


</div>
@endsection
