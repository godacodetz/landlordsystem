<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->reference ?? $invoice->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-size: 14px; background:#fff; color:#000; }
        .invoice-box {
            max-width: 900px; margin: auto; padding: 15px;
            border: 1px solid #eee; background: #fff;
        }
        .table > :not(caption) > * > * { padding: .2rem .4rem; font-size: 14px; }
        th { background: #f8f9fa; font-size: 14px; font-weight: 600; }
        h5, h6, p { margin-bottom: .2rem; font-size: 14px; }
        .btn { font-size: 14px; padding: 2px 6px; }
        @media print { .no-print { display:none; } }
    </style>
</head>
<body>
<div class="invoice-box">
<!-- Header -->
    <div class="text-center mb-3">
        <h3 class="mb-1">{{ $invoice->property?->owner?->busness_name ?? $invoice->property?->owner?->name ?? '-' }}</h3>
        <small class="d-block">{{ $invoice->property?->owner?->phone ?? '' }}</small>
        <small class="d-block">{{ $invoice->property?->owner?->location ?? '' }}</small>
    </div>

    <h4 class="text-center mb-3">___________________________________INVOICE___________________________________________</h4>

    {{-- FROM / Landlord --}}
    <div class="row mb-2">
        <div class="col-sm-6">
            <h5>From (Landlord)</h5>
            <p>
                {{ $invoice->property?->owner?->name ?? '-' }}<br>
            </p>
        </div>
        <div class="col-sm-6 text-end">
            <h5>Invoice</h5>
            <p>
                Reference: {{ $invoice->reference ?? $invoice->id }}<br>
                Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}<br>
                Due Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->addDays(3)->format('d M Y') }}
            </p>
        </div>
    </div>

    {{-- BILL TO / Tenant --}}
    <div class="row mb-2">
        <div class="col-sm-6">
            <h6>Bill To (Tenant):</h6>
            <p>
                {{ $invoice->tenant?->name ?? 'Tenant' }}<br>
                {{ $invoice->tenant?->phone ?? '' }}
            </p>
        </div>
       
    </div>

    @php
        $start = \Carbon\Carbon::parse($invoice->lease->start_date);
        $end = \Carbon\Carbon::parse($invoice->lease->end_date);
        $months = $start->diffInMonths($end) ?: 1;
        $paidAmount = $invoice->payments->sum('amount');
        $balance = $invoice->amount - $paidAmount;
    @endphp

    {{-- TABLE ya invoice items --}}
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>Qty (Months)</th>
                <th>Description</th>
                <th>Unit Price (Tsh)</th>
                <th>Total (Tsh)</th>
                <th>Paid (Tsh)</th>
                <th>Balance (Tsh)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">{{ round($months) }}</td>
                <td>Rent Payment for {{ round($months) }} from ({{ $start->format('M Y') }} - {{ $end->format('M Y') }})</td>
                <td class="text-end">{{ number_format($invoice->lease->rent, 2) }}</td>
                <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                <td class="text-end">{{ number_format($paidAmount, 2) }}</td>
                <td class="text-end">{{ number_format($balance, 2) }}</td>
                <td class="text-center">{{ $balance <= 0 ? 'Paid' : 'Pending' }}</td>
            </tr>
        </tbody>
    </table>

    {{-- SUMMARY --}}
    <table class="table table-borderless mt-2">
        <tr>
            <td class="text-end" width="80%"><strong>Subtotal:</strong></td>
            <td>Tsh {{ number_format($invoice->amount, 2) }}</td>
        </tr>
        <tr>
            <td class="text-end"><strong>Tax:</strong></td>
            <td>Tsh 0.00</td>
        </tr>
        <tr>
            <td class="text-end"><strong>Total Due:</strong></td>
            <td><strong>Tsh {{ number_format($balance, 2) }}</strong></td>
        </tr>
    </table>
    <div>
        <center><em>We appreciate your business and we look forward to serving you again Soon.!</em></center>
    </div>
     <em><div class="col-sm-2 text-end">
            <h6>Property & Unit:</h6>
            <p>
                {{ $invoice->property?->name ?? '-' }}<br>
                Unit: {{ $invoice->tenant?->unit?->unit_number ?? '-' }}
            </p>
        </div>
    </em>

    <div class="text-center no-print mt-2">
        <button onclick="window.print()" class="btn btn-primary me-1">
            <i class="bi bi-printer"></i> Print
        </button>

        @php
            $phone = preg_replace('/\D/', '', $invoice->tenant?->user->phone ?? '');
            $tenantName = $invoice->tenant?->user->name ?? 'Tenant';
            $landlordName = $invoice->property?->owner?->business_name ?? $invoice->property?->owner?->name ?? 'Landlord';
            $propertyName = $invoice->property?->name ?? '-';
            $unitName = $invoice->tenant?->unit?->unit_number ?? '-';
            $reference = $invoice->reference ?? $invoice->id;
            $amount = number_format($invoice->amount, 2);
            $balanceDue = number_format($balance, 2);
            $invoiceDate = \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y');
            $dueDate = \Carbon\Carbon::parse($invoice->invoice_date)->addDays(3)->format('d M Y');

            $whatsappMessage = urlencode(
                "Hello $tenantName,\n\nYou have a new invoice from $landlordName.\n" .
                "Property: $propertyName\nUnit: $unitName\nReference: $reference\n" .
                "Amount: Tsh $amount\nBalance: Tsh $balanceDue\nInvoice Date: $invoiceDate\nDue Date: $dueDate\n\nThank you."
            );
        @endphp

        <a href="https://wa.me/{{ $phone }}?text={{ $whatsappMessage }}" target="_blank" class="btn btn-success {{ $phone ? '' : 'disabled' }}">
            Share via WhatsApp
        </a>
    </div>
</div>
</body>
</html>
