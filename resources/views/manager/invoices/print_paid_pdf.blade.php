<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->reference }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #000; }
        .invoice-container {
            width: 100%;
            min-height: 100%;
            padding: 20px;
            background: #fff;
        }
        .text-end { text-align:right; }
        .text-center { text-align:center; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        table,th,td { border:1px solid #333; }
        th,td { padding:8px; }
        th { background:#f2f2f2; }

        /* Dompdf page-break control */
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
<div class="invoice-container">
    <div class="text-center mb-4">
        <h3>{{ $invoice->landlord->busness_name ?? config('app.name') }}</h3>
        <p>{{ $invoice->landlord->location ?? '' }}</p>
        <p>{{ $invoice->landlord->phone ?? '' }} | {{ $invoice->landlord->email ?? '' }}</p>
    </div>

    <h4 class="text-center">INVOICE</h4>

    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <div>
            <strong>Bill To:</strong><br>
            {{ $invoice->tenant->user->name ?? '' }}<br>
            {{ $invoice->tenant->user->location ?? $invoice->landlord->location ?? '' }}
        </div>
        <div class="text-end">
            <p><strong>Invoice #:</strong> {{ $invoice->reference }}</p>
            <p><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</p>
            <p><strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->addDay(3)->format('d M Y') }}</p>
        </div>
    </div>

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Item & Description</th>
            <th class="text-end">Qty</th>
            <th class="text-end">Rate</th>
            <th class="text-end">Amount</th>
        </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ $invoice->description ?? 'Rent / Service for unit ' }} 
                    {{ $invoice->tenant->unit->unit_number ?? 'That will be assigned soon' }}<br> Property 
                    {{ $invoice->property->name ?? 'That will be assigned soon' }}  
                    {{ $invoice->landlord->location?? '' }}
                </td>
                <td class="text-end">
    @php
        $leaseMonths = 1;
        if (isset($invoice->lease->start_date) && isset($invoice->lease->end_date)) {
            $leaseMonths = floor(\Carbon\Carbon::parse($invoice->lease->start_date)
                            ->diffInMonths(\Carbon\Carbon::parse($invoice->lease->end_date)));
        }
    @endphp
    {{ $leaseMonths }}
</td>

                <td class="text-end">{{ number_format($invoice->lease->unit->rent_amount,2) }}</td>
                <td class="text-end">{{ number_format($invoice->amount,2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="text-end" style="margin-top:20px;">
        <p><strong>Sub Total:</strong> {{ number_format($invoice->amount,2) }}</p>
        <p><strong>Payment Made:</strong> {{ number_format($invoice->payments_total ?? $invoice->amount,2) }}</p>
        <p><strong>Balance Due:</strong> {{ number_format($invoice->balance_due ?? 0,2) }}</p>
    </div>

    <p style="margin-top:40px; text-align:center;">
        We appreciate your business and look forward to serving you again soon.<br>
        <em>Thank you for choosing {{ $invoice->landlord->busness_name ?? config('app.name') }}.</em>
    </p>
</div>
</body>
</html>
