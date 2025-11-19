<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cashier Expenses Report PDF</title>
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
    <h3 class="text-center" style="margin-top:0;">Cashier Expenses Report</h3>
    <p class="text-center" style="margin-top:0;font-size:11px;">
        This report shows all expenses recorded by the cashier under the landlord's properties.
    </p>

    <h3>Expense Details</h3>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Property</th>
            <th>Type</th>
            
            <th class="text-right">Amount</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        @foreach($expenses as $index => $expense)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $expense->title }}</td>
                <td>{{ $expense->description ?? 'Expenses for ' . $expense->title }}</td>
                <td>{{ $expense->property->name ?? '-' }}</td>
                <td>{{ $expense->type }}</td>
                
                <td class="text-right">{{ number_format($expense->amount,2) }}</td>
                <td>{{ $expense->created_at->format('d-m-Y') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr class="fw-bold">
            <td colspan="6" class="text-right">Total Expenses</td>
            <td class="text-right">{{ number_format($totalExpenses,2) }}</td>
            <td></td>
        </tr>
        </tfoot>
    </table>

    <div class="footer">
        Printed by: {{ auth()->user()->name }} on {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>
