@extends('layouts.app')

@php
use Illuminate\Support\Str;
use Carbon\Carbon;

$now = Carbon::now();

// Function ya kubadilisha diff ya start & end date kuwa readable text
$formatLeaseDuration = function($start, $end) use ($now) {
    if(!$start || !$end) return ['text'=>'N/A','isPast'=>false];

    $startDate = Carbon::parse($start);
    $endDate   = Carbon::parse($end);

    $diffMonths = $startDate->diffInMonths($endDate,false);
    $isPast = $diffMonths < 0;
    $diffAbs = abs($diffMonths);

    if($diffAbs>0){
        $years = intdiv($diffAbs,12);
        $months = $diffAbs % 12;
        $text = '';
        if($years>0) $text .= $years . ' ' . Str::plural('year',$years) . ' ';
        if($months>0) $text .= $months . ' ' . Str::plural('month',$months);
        if($text==='') $text='0 months';
    } else {
        $diffWeeks = $startDate->diffInWeeks($endDate,false);
        if($diffWeeks>0){
            $text = $diffWeeks . ' ' . Str::plural('week',$diffWeeks);
        } else {
            $diffDays = $startDate->diffInDays($endDate,false);
            $text = $diffDays . ' ' . Str::plural('day',$diffDays);
        }
    }

    return ['text'=>$text,'isPast'=>$isPast];
};

// Init default values to prevent undefined variable errors
$passed = ['text'=>'0 months', 'isPast'=>false];
$remaining = ['text'=>'N/A', 'isPast'=>false];
$leaseEnd = null;

if($units->count() > 0){
    $firstUnit = $units->first();
    $firstLease = $firstUnit->leases->first();

    $leaseStart = $firstLease?->start_date ? Carbon::parse($firstLease->start_date) : null;
    $leaseEnd   = $firstLease?->end_date   ? Carbon::parse($firstLease->end_date)   : null;

    $passed = $leaseStart ? $formatLeaseDuration($leaseStart, $now) : $passed;
    $remaining = $leaseEnd ? $formatLeaseDuration($now, $leaseEnd) : $remaining;
}
@endphp

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-p6S5Vx4Zsm9SXj2/1T8H1ZY/9Zj+EyxawNHg+WwhS2H7MLW+y23f0uKYJ0Hc0t4YF0k/vmYF3xj0w4g0s8MxGQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container-fluid py-4">

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card bg-success text-white shadow-lg rounded-3 position-relative overflow-hidden">
                <div class="card-body d-flex flex-column">
                    <i class="fa-solid fa-check-circle position-absolute top-0 end-0 opacity-25 fs-1 me-3 mt-3"></i>
                    <p class="mb-1 fw-bold">Total Paid</p>
                    <h4 class="fw-bold">Tsh {{ number_format($totalPaid, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card bg-danger text-white shadow-lg rounded-3 position-relative overflow-hidden">
                <div class="card-body d-flex flex-column">
                    <i class="fa-solid fa-triangle-exclamation position-absolute top-0 end-0 opacity-25 fs-1 me-3 mt-3"></i>
                    <p class="mb-1 fw-bold">Total Due</p>
                    <h4 class="fw-bold">Tsh {{ number_format($totalDue, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card bg-primary text-white shadow-lg rounded-3 position-relative overflow-hidden">
                <div class="card-body d-flex flex-column">
                    <i class="fa-solid fa-calendar-days position-absolute top-0 end-0 opacity-25 fs-1 me-3 mt-3"></i>
                    <p class="mb-1 fw-bold">Time Passed</p>
                    <h4 class="fw-bold">{{ $passed['text'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card bg-warning text-dark shadow-lg rounded-3 position-relative overflow-hidden">
                <div class="card-body d-flex flex-column">
                    <i class="fa-solid fa-hourglass-half position-absolute top-0 end-0 opacity-25 fs-1 me-3 mt-3"></i>
                    <p class="mb-1 fw-bold">Time Remaining</p>
                    <h4 class="fw-bold">
                        @if($leaseEnd)
                            @if($remaining['isPast'])
                                <span class="text-danger">Expired {{ $remaining['text'] }} ago</span>
                            @else
                                <span class="text-success">{{ $remaining['text'] }}</span>
                            @endif
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Tenant Units Table -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow-sm rounded-3">
                <div class="card-header bg-light fw-bold"><i class="fa-solid fa-house me-2"></i>Your Units & Leases</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Unit</th>
                                    <th>Property</th>
                                    <th>Landlord</th>
                                    <th>Lease Start</th>
                                    <th>Lease End</th>
                                    <th>Duration Remaining</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($units as $index => $unit)
                                    @php
                                        $lease = $unit->leases->first();
                                        if($lease){
                                            $duration = $formatLeaseDuration($lease->start_date, $lease->end_date);
                                            $isExpired = $duration['isPast'];
                                        } else {
                                            $duration = ['text'=>'N/A','isPast'=>false];
                                            $isExpired = false;
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $unit->unit_number }}</td>
                                        <td>{{ $unit->property->name ?? '-' }}</td>
                                        <td>{{ $unit->property->landlord->name ?? '-' }}</td>
                                        <td>{{ $lease ? Carbon::parse($lease->start_date)->format('d M Y') : '-' }}</td>
                                        <td>{{ $lease ? Carbon::parse($lease->end_date)->format('d M Y') : '-' }}</td>
                                        <td class="text-center">
                                            <span class="{{ $isExpired ? 'text-danger' : 'text-success' }}">
                                                {{ $duration['text'] }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($lease)
                                                @if($isExpired)
                                                    <i class="fa-solid fa-triangle-exclamation text-danger" title="Expired"></i>
                                                @else
                                                    <i class="fa-solid fa-check-circle text-success" title="Active"></i>
                                                @endif
                                            @else
                                                <i class="fa-solid fa-minus text-muted" title="N/A"></i>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if(Route::has('tenant.units.show'))
                                                <a href="{{ route('tenant.units.show', $unit->id) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No units or leases assigned.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Support Tickets -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm rounded-3">
                <div class="card-header bg-light fw-bold">
                    <i class="fa-solid fa-ticket-alt me-2"></i>Recent Tickets
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTickets as $ticket)
                                    @php
                                        $icon = match($ticket->status) {
                                            'open' => '<i class="fa-solid fa-circle text-success" title="Open"></i>',
                                            'new' => '<i class="fa-solid fa-star text-primary" title="New"></i>',
                                            'in_progress' => '<i class="fa-solid fa-spinner text-warning" title="In Progress"></i>',
                                            'closed' => '<i class="fa-solid fa-xmark text-secondary" title="Closed"></i>',
                                            default => '<i class="fa-solid fa-question text-dark" title="Unknown"></i>'
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $ticket->subject ?? '-' }}</td>
                                        <td class="text-center">{!! $icon !!}</td>
                                        <td>{{ optional($ticket->created_at)->format('d M Y') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No tickets found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
