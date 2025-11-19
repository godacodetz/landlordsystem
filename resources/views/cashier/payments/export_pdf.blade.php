<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payments Export PDF</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #0d6efd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #dee2e6;
        }
        th {
            background-color: #f8f9fa;
            text-align: left;
        }
        td, th {
            padding: 8px;
        }
        tfoot td {
            font-weight: bold;
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h3>Payments Report</h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tenant</th>
                <th>Invoice Ref</th>
                <th>Amount (Tsh)</th>
                <th>Method</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @php $totalAmount = 0; @endphp
            @foreach($payments as $payment)
                @php $totalAmount += $payment->amount; @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->tenant->name ?? '-' }}</td>
                    <td>{{ $payment->invoice->reference ?? '-' }}</td>
                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->method ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">Total</td>
                <td>{{ number_format($totalAmount, 2) }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <p style="text-align: center; font-size: 11px;">Generated on {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</p>
</body>
</html>
