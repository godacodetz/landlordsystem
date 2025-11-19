<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cashier Reports PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 5px; }
        th { background: #f2f2f2; }
        .text-right { text-align:right; }
        .fw-bold { font-weight:bold; }
        .text-center { text-align:center; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 11px;
            text-align: center;
            color: #555;
        }
    </style>
</head>
<body>
    {{-- Business/Company Name --}}
    <h1 class="text-center" style="margin-bottom:0;">{{ $landlordBusinessName }}</h1>
    <h3 class="text-center" style="margin-top:0;">Cashier Reports</h3>
    <p class="text-center" style="margin-top:0;font-size:11px;">
        This report shows payments received, all expenses and property details managed by the cashier.
    </p>

    <p><strong>Total Tenants:</strong> {{ $tenantsCount }}</p>
    <p><strong>Total Invoices:</strong> {{ $totalInvoices }}</p>

    <h3>Invoice Details</h3>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Tenant Name</th>
            <th>Unit</th>
            <th>Property</th>
            <th>Invoice Amount</th>
            <th>Paid Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach($invoiceDetails as $index => $row)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $row['tenant_name'] }}</td>
                <td>{{ $row['unit_name'] }}</td>
                <td>{{ $row['property_name'] }}</td>
                <td class="text-right">{{ number_format($row['amount_invoice'],2) }}</td>
                <td class="text-right">{{ number_format($row['amount_paid'],2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr class="fw-bold">
            <td colspan="4" class="text-right">Sub-Total</td>
            <td class="text-right">{{ number_format($invoiceDetails->sum('amount_invoice'),2) }}</td>
            <td class="text-right">{{ number_format($invoiceDetails->sum('amount_paid'),2) }}</td>
        </tr>
        <tr class="fw-bold">
            <td colspan="5" class="text-right">Expenses</td>
            <td class="text-right">{{ number_format($totalExpenses,2) }}</td>
        </tr>
        <tr class="fw-bold">
            <td colspan="5" class="text-right">Cash Amount (Paid - Expenses)</td>
            <td class="text-right">
                {{ number_format($invoiceDetails->sum('amount_paid') - $totalExpenses,2) }}
            </td>
        </tr>
        </tfoot>
    </table>

    <div class="footer">
        Printed by: {{ auth()->user()->name }} on {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>
