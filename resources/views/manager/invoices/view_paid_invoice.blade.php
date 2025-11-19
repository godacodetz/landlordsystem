<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->reference }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #000; margin: 0; padding: 0; background: #fff; }
        .invoice-paper { max-width: 800px; margin: 30px auto; padding: 30px; border: 1px solid #ccc; border-radius: 0.5rem; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; vertical-align: middle; }
        th { background: #f2f2f2; }
        .totals-table { width: 100%; margin-top: 20px; }
        .totals-table td { padding: 5px; }
        .totals-table tr td:first-child { text-align: right; }
        .footer { text-align: center; margin-top: 40px; font-size: 11px; color: #555; }
        @media print { body { margin:0; padding:0; } }
    </style>
    <script>
        window.onload = function() { window.print(); }
    </script>
</head>
<body>
<div class="invoice-paper">
    <!-- Header -->
    <div class="text-center mb-3">
        <h3>{{ $invoice->landlord->busness_name ?? config('app.name') }}</h3>
        <p><strong>Property Owner:</strong> {{ $invoice->landlord->name ?? 'N/A' }}</p>
        <small>{{ $invoice->landlord->location ?? '' }}</small><br>
        <small>{{ $invoice->landlord->phone ?? '' }} | {{ $invoice->landlord->email ?? '' }}</small>

        @if(isset($invoice->property->owner))
            <hr style="margin:10px 0;">
            
        @endif
    </div>

    <h4 class="text-center mb-4">INVOICE</h4>

    <!-- Bill To & Invoice Info -->
    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <div>
            <strong>Bill To:</strong><br>
            {{ $invoice->tenant->user->name ?? '' }}<br>
            {{ $invoice->tenant->user->location ?? '' }}
        </div>
        <div class="text-end">
            <p><strong>Invoice #:</strong> {{ $invoice->reference }}</p>
            <p><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</p>
            <p><strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</p>
        </div>
    </div>

    <!-- Items Table -->
    <table class="table table-bordered table-sm">
        <thead class="table-light text-center">
            <tr>
                <th>#</th>
                <th>Item & Description</th>
                <th class="text-end">Months</th>
                <th class="text-end">Rate</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php
                use Carbon\Carbon;
                $start = Carbon::parse($invoice->lease->start_date ?? $invoice->invoice_date);
                $end   = Carbon::parse($invoice->lease->end_date ?? $invoice->due_date);
                $months = $start->diffInMonths($end) + ($start->diffInDays($end) % 30 > 0 ? 1 : 0); // Round up
            @endphp
            <tr>
                <td class="text-center">1</td>
                <td>{{ $invoice->description ?? 'Rent / Service' }} for {{ $invoice->lease->unit->unit_number ??  ' ' }}</td>
                <td class="text-end">{{ $months }}</td>
                <td class="text-end">{{ number_format($invoice->lease->unit->rent_amount ?? $invoice->amount, 0) }}</td>
                <td class="text-end">{{ number_format($invoice->amount, 0) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Totals -->
    <table class="totals-table">
        <tr>
            <td><strong>Sub Total:</strong></td>
            <td class="text-end">{{ number_format($invoice->amount, 0) }}</td>
        </tr>
        <tr>
            <td><strong>Payment Made:</strong></td>
            <td class="text-end">{{ number_format($invoice->payments_total ?? 0, 0) }}</td>
        </tr>
        <tr>
            <td><strong>Balance Due:</strong></td>
            <td class="text-end">{{ number_format($invoice->balance_due ?? $invoice->amount, 0) }}</td>
        </tr>
    </table>

    <div class="footer">
        Thank you for choosing {{ $invoice->landlord->busness_name ?? config('app.name') }}.
    </div>
</div>
</body>
</html>
