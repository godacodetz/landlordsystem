@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h4 class="mb-4 fw-bold text-primary">Manager Dashboard</h4>

    {{-- Top Stats Cards --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['icon' => 'bi-building', 'label' => 'Properties', 'value' => $propertiesCount],
                ['icon' => 'bi-people', 'label' => 'Tenants', 'value' => $tenantsCount],
                ['icon' => 'bi-cash-stack', 'label' => 'Payments Received', 'value' => number_format($payments, 2) . ' TZS'],
                ['icon' => 'bi-wallet2', 'label' => 'Total Profit', 'value' => number_format($totalProfit, 2) . ' TZS'],
            ];
        @endphp

        @foreach($cards as $index => $card)
            <div class="col-md-3">
                <div class="card dashboard-card shadow-sm border-0 text-center h-100 card-{{ $index + 1 }}">
                    <div class="card-body">
                        <i class="bi {{ $card['icon'] }} mb-2 dashboard-icon"></i>
                        <p class="mb-1 small text-muted mt-2">{{ $card['label'] }}</p>
                        <h5 class="mb-0">{{ $card['value'] }}</h5>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Properties Summary --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-light text-dark d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i> Properties Summary</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>Property Name</th>
                            <th class="text-center">Empty Units</th>
                            <th class="text-center">Occupied Units</th>
                            <th class="text-center">Total Units</th>
                            <th class="text-end">Payments (TZS)</th>
                            <th class="text-end">Expenses (TZS)</th>
                            <th class="text-end">Profit (TZS)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalEmpty = 0;
                            $totalOccupied = 0;
                            $totalUnitsAll = 0;
                            $totalCollected = 0;
                            $totalExpensesAll = 0;
                            $totalProfitAll = 0;
                        @endphp
                        @foreach($propertiesSummary as $property)
                            @php
                                $empty = $property['empty_units'];
                                $occupied = $property['occupied_units'];
                                $total = $property['total_units'];
                                $collected = $property['payments'];
                                $expenses = $property['expenses'];
                                $profit = $property['profit'];

                                $totalEmpty += $empty;
                                $totalOccupied += $occupied;
                                $totalUnitsAll += $total;
                                $totalCollected += $collected;
                                $totalExpensesAll += $expenses;
                                $totalProfitAll += $profit;
                            @endphp
                            <tr>
                                <td>{{ $property['name'] }}</td>
                                <td class="text-center">{{ $empty }}</td>
                                <td class="text-center">{{ $occupied }}</td>
                                <td class="text-center">{{ $total }}</td>
                                <td class="text-end">{{ number_format($collected, 2) }}</td>
                                <td class="text-end">{{ number_format($expenses, 2) }}</td>
                                <td class="text-end">{{ number_format($profit, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-light fw-bold">
                        <tr>
                            <td>Total</td>
                            <td class="text-center">{{ $totalEmpty }}</td>
                            <td class="text-center">{{ $totalOccupied }}</td>
                            <td class="text-center">{{ $totalUnitsAll }}</td>
                            <td class="text-end">{{ number_format($totalCollected, 2) }}</td>
                            <td class="text-end">{{ number_format($totalExpensesAll, 2) }}</td>
                            <td class="text-end">{{ number_format($totalProfitAll, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Leases Expiring Soon --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-light text-dark d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i> Leases Expiring Soon</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>Tenant</th>
                            <th>Property</th>
                            <th>Unit</th>
                            <th class="text-center">Expiry Date</th>
                            <th class="text-end">Time Left</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leasesExpiring as $lease)
                            @php
                                $end = \Carbon\Carbon::parse($lease->end_date);
                                $now = now();
                                $daysLeft = $now->diffInDays($end, false); // false means allow negative
                                $daysLeft = abs(floor($daysLeft)); // always positive whole number

                                if ($daysLeft >= 30) {
                                    $monthsLeft = floor($daysLeft / 30);
                                    $timeLeft = $monthsLeft . ' month' . ($monthsLeft > 1 ? 's' : '');
                                } else {
                                    $timeLeft = $daysLeft . ' day' . ($daysLeft > 1 ? 's' : '');
                                }
                            @endphp
                            <tr>
                                <td>{{ $lease->tenant->name ?? '' }}</td>
                                <td>{{ $lease->property->name ?? '' }}</td>
                                <td>{{ $lease->unit->unit_number ?? '' }}</td>
                                <td class="text-center">{{ $end->format('d M Y') }}</td>
                                <td class="text-end">{{ $timeLeft }}</td>
                            </tr>
                        @endforeach
                        @if($leasesExpiring->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center text-muted">No leases expiring soon</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Styles --}}
<style>
.dashboard-card {
    border-radius: 0.75rem;
    transition: all 0.3s ease-in-out;
    cursor: pointer;
    color: #1764e8ff;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.dashboard-icon {
    font-size: 1.8rem;
    color: #f7fdfeea;
    transition: color 0.3s;
}

.dashboard-card:hover .dashboard-icon {
    color: #fff;
}

/* Soft pastel background for 4 cards */
.card-1 { background-color: #2a19eaff; }  /* light blue */
.card-2 { background-color: #191817ff; }  /* light pink */
.card-3 { background-color: #e04179ff; }  /* light orange */
.card-4 { background-color: #0be7549d; }  /* light purple */
</style>
@endsection
