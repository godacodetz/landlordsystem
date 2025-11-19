<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoices Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2, h4 {
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
        .summary-row th, .summary-row td {
            background-color: #f9f9f9;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>INVOICE REPORT</h2>
        <h4>{{ now()->format('d-M-Y H:i') }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tenant</th>
                <th>Invoice Ref</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $invoice->tenant->user->name ?? '' }}</td>
                <td>{{ $invoice->reference }}</td>
                <td>{{ number_format($invoice->amount, 2) }}</td>
                <td>{{ ucfirst($invoice->status) }}</td>
                <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d-M-Y') }}</td>
            </tr>
            @endforeach

            {{-- Summary rows --}}
            <tr class="summary-row">
                <td colspan="3">Total Paid</td>
                <td>{{ number_format($totalPaid,2) }}</td>
                <td colspan="2"></td>
            </tr>
            <tr class="summary-row">
                <td colspan="3">Total Unpaid</td>
                <td>{{ number_format($totalUnpaid,2) }}</td>
                <td colspan="2"></td>
            </tr>
            <tr class="summary-row">
                <td colspan="3">Total Amount (All)</td>
                <td>{{ number_format($totalAll,2) }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Printed by {{ auth()->user()->name }} | Page: {PAGE_NUM} of {PAGE_COUNT}
    </div>
</body>
</html>
