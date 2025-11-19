{{-- resources/views/manager/reports/financial_pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Report - {{ $month }}/{{ $year }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
        }

        .header h4 {
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }

        .summary .card {
            border: 1px solid #000;
            padding: 10px;
            width: 30%;
            text-align: center;
            border-radius: 3px;
        }

        .summary .card h6 {
            margin: 0;
            font-size: 12px;
        }

        .summary .card h4 {
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        th {
            background-color: #fff;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .total {
            margin-top: 20px;
            text-align: right;
        }

        .total p {
            margin: 2px 0;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: left;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <h1>{{ $landlord_name ?? 'Landlord' }}</h1>
        <h4>Financial Report</h4>
        <p>Month: {{ $month }}, Year: {{ $year }}</p>
    </div>

    {{-- Payments Table --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Reference</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $p->paid_at }}</td>
                <td>{{ $p->invoice->reference ?? 'N/A' }}</td>
                <td>{{ number_format($p->amount, 2) }} TZS</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">No payments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="total">
        <p>Total Income: {{ number_format($income,2) }} TZS</p>
        <p>Total Expenses: {{ number_format($expense,2) }} TZS</p>
        <p>Profit: {{ number_format($profit,2) }} TZS</p>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Printed by: {{ $user->name ?? 'System' }} <br>
        Printed on: {{ now()->format('d-m-Y H:i') }}
    </div>

</body>
</html>
