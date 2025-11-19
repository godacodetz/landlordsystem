<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->reference }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #000;
            background: #f8f9fa;
            padding: 20px;
        }

        .invoice-paper {
            background: #fff;
            padding: 30px;
            margin: auto;
            max-width: 800px;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #333;
        }

        th, td {
            padding: 8px;
            vertical-align: middle;
        }

        th {
            background: #f2f2f2;
        }

        .totals-table {
            width: 100%;
            margin-top: 20px;
        }

        .totals-table td {
            padding: 5px;
        }

        .totals-table tr td:first-child {
            text-align: right;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 11px;
            color: #555;
        }

        .page-break { page-break-after: always; }
    </style>
</head>
<body>
<div class="invoice-paper">
    <!-- Header -->
    <div class="text-center mb-3">
        <h3 class="mb-1">{{ $invoice->landlord->busness_name ?? config('app.name') }}</h3>
        <small class="d-block">{{ $invoice->landlord->location ?? '' }}</small>
        <small class="d-block">{{ $invoice->landlord->phone ?? '' }} | {{ $invoice->landlord->email ?? '' }}</small>

        @if(isset($invoice->property->owner))
            <hr>
            <p><strong>Property Owner:</strong> {{ $invoice->property->owner->name ?? 'N/A' }}</p>
            <p>{{ $invoice->property->owner->location ?? 'N/A' }}</p>
            <p>{{ $invoice->property->owner->email ?? 'N/A' }} | {{ $invoice->property->owner->phone ?? 'N/A' }}</p>
        @endif
    </div>

    <h4 class="text-center mb-3">INVOICE</h4>

    <!-- Bill To & Invoice Info -->
    <div class="d-flex justify-content-between mb-3">
        <div>
            <strong>Bill To:</strong><br>
            {{ $invoice->tenant->user->name ?? '' }}<br>
            {{ $invoice->tenant->user->location ?? '' }}
        </div>
        <div class="text-end">
            <p class="mb-1"><strong>Invoice #:</strong> {{ $invoice->reference }}</p>
            <p class="mb-1"><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</p>
            <p class="mb-1"><strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->addDay(3)->format('d M Y') }}</p>
        </div>
    </div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:55%;">Item & Description</th>
                <th style="width:10%;" class="text-end">Qty</th>
                <th style="width:15%;" class="text-end">Rate</th>
                <th style="width:15%;" class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->items ?? [] as $i => $item)
            <tr>
                <td class="text-center">{{ $i+1 }}</td>
                <td>{{ $invoice->description ?? 'Rent / Service for unit ' }} 
                    {{ $invoice->tenant->unit->unit_number ?? 'Pending' }}<br> 
                    Property {{ $invoice->property->name ?? 'N/A' }}  
                    {{ $invoice->landlord->location ?? '' }}
                </td>

                <td>
                    @php
                        $leaseMonths = 1;
                        if (isset($invoice->lease->start_date) && isset($invoice->lease->end_date)) {
                            $leaseMonths = intval(\Carbon\Carbon::parse($invoice->lease->start_date)
                            ->diffInMonths(\Carbon\Carbon::parse($invoice->lease->end_date)));
                        }
                    @endphp
                    {{ $leaseMonths }}
                </td>
                <td class="text-end">{{ number_format($item->lease->unit->rent_amount, 0) }}</td>
                <td class="text-end">{{ number_format($item->amount, 0) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No items found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Totals -->
    <table class="totals-table">
        <tr>
            <td><strong>Sub Total:</strong></td>
            <td class="text-end">{{ number_format($invoice->sub_total, 0) }}</td>
        </tr>
        <tr>
            <td><strong>Payment Made:</strong></td>
            <td class="text-end">-{{ number_format($invoice->payments_total, 0) }}</td>
        </tr>
        <tr>
            <td><strong>Balance Due:</strong></td>
            <td class="text-end">{{ number_format($invoice->balance_due, 0) }}</td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        We appreciate your business and look forward to serving you again soon.<br>
        <em>Thank you for choosing {{ $invoice->landlord->busness_name ?? config('app.name') }}.</em>
    </div>
</div>
</body>
</html>
