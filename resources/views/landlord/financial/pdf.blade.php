<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Financial Report - {{ $month }}/{{ $year }}</title>
    <style>
        @page { margin: 30px 20px; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            margin: 0;
        }
        h1,h2,h3,h4 { margin:0; padding:0; }
        .container { width: 100%; }

        .watermark {
            position: fixed;
            top: 40%;
            left: 8%;
            font-size: 50px;
            color: #cccccc;
            transform: rotate(-30deg);
            opacity: 0.12;
            z-index: -1;
            white-space: nowrap;
        }

        .header-info, .summary { margin-bottom: 15px; }
        .header-info div, .summary div { margin-bottom: 3px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td { border: 1px solid #aaa; }
        th, td { padding: 6px; text-align: left; }
        th { background-color: #f4f4f4; font-weight: bold; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }

        .footer-sign {
            margin-top: 40px;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
        .sign-box {
            width: 45%;
            text-align: center;
        }
        .sign-line {
            border-top: 1px solid #000;
            margin-top: 50px;
            font-size: 11px;
        }
        .footer-meta {
            margin-top: 20px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>
<body>

<div class="watermark">
    {{ $property_id ? \App\Models\Property::find($property_id)->name : 'All Properties' }}
    - {{ auth()->user()->name }}
</div>

<div class="container">
    <h2 class="text-center">{{ auth()->user()->busness_name }} Financial Report</h2>
    <h3 class="text-center">All Payments List</h3>

    {{-- Header Info --}}
    <div class="header-info">
        <div><strong>Landlord Name:</strong> {{ auth()->user()->name }}</div>
        <div><strong>Month:</strong> {{ $month }}</div>
        <div><strong>Year:</strong> {{ $year }}</div>
        <div><strong>Property:</strong> {{ $property_id ? \App\Models\Property::find($property_id)->name : 'All Properties' }}</div>
        <div><strong>Location:</strong> {{ $location ?? 'All Locations' }}</div>
    </div>

   
    {{-- Transactions Table --}}
    <div class="transactions">
        <h4>Transactions</h4>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Property</th>
                <th>Tenant</th>
                <th>Invoice Reference</th>
                <th>Amount (TZS)</th>
                
            </tr>
            </thead>
            <tbody>
            @forelse($transactions as $i => $t)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $t->paid_at ? \Carbon\Carbon::parse($t->paid_at)->format('Y-m-d') : $t->created_at->format('Y-m-d') }}</td>
                    <td>{{ $t->lease->unit->property->name ?? ($t->property->name ?? 'N/A') }}</td>
                    <td>{{ $t->lease->tenant->name ?? 'N/A' }}</td>
                    <td>{{ $t->description ?? ($t->invoice->reference ?? 'N/A') }}</td>
                    <td class="text-end">{{ number_format($t->amount ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No transactions found</td>
                </tr>
            @endforelse
            </tbody>
            <tfoot>
            <tr>
                <th colspan="5" class="text-end">Total Income</th>
                <th class="text-end">{{ number_format($income,2) }}</th>
            </tr>
            <tr>
                <th colspan="5" class="text-end">Total Expenses</th>
                <th class="text-end">{{ number_format($totalExpenses,2) }}</th>
            </tr>
            <tr>
                <th colspan="5" class="text-end">Profit</th>
                <th class="text-end">{{ number_format($profit,2) }}</th>
            </tr>
            </tfoot>
        </table>
    </div>

    {{-- Footer with Sign --}}
    <div class="footer-sign">
        <div class="sign-box">
            <div class="sign-line">Signature (Landlord)</div>
        </div>
        <div class="sign-box">
            <div class="sign-line">Signature (Cashier)</div>
        </div>
    </div>

    {{-- Printed by and Date below signatures --}}
    <div class="footer-meta">
        Printed by: {{ auth()->user()->name }} ({{ auth()->user()->email }})<br>
        Printed on: {{ now()->format('Y-m-d H:i:s') }}
    </div>
</div>
</body>
</html>
