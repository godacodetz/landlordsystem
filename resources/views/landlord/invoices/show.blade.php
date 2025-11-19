<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body { font-size: 10px; background: #fff; color: #000; }
    .invoice-box {
        max-width: 950px;
        margin: auto;
        padding: 20px;
        border: 1px solid #eee;
        background: #fff;
    }
    .table > :not(caption) > * > * { padding: .25rem .4rem; font-size: 10px; }
    th { background: #f8f9fa; font-size: 10px; font-weight: 600; }
    .table th, .table td { vertical-align: middle; }
    h5, h6, p { margin-bottom: .3rem; font-size: 10px; }
    .btn { font-size: 10px; padding: 3px 6px; }
    @media print { .no-print { display: none; } }
</style>

<div class="invoice-box">

    {{-- FROM / LANDLORD --}}
    <div class="row mb-2">
        <div class="col-sm-6">
            <h5>From (Landlord)</h5>
            <p>
                {{ $invoice->lease->property->landlord->name ?? '-' }}<br>
                {{ $invoice->lease->property->landlord->phone ?? '' }}
            </p>
        </div>
        <div class="col-sm-6 text-end">
            <h5>Invoice</h5>
            <p>
                Reference: <strong>{{ $invoice->reference }}</strong><br>
                Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}<br>
                Due Date: {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
            </p>
        </div>
    </div>

    {{-- BILL TO / TENANT --}}
    <div class="row mb-2">
        <div class="col-sm-6">
            <h6>Bill To (Tenant):</h6>
            <p>
                {{ $invoice->lease->tenant->name ?? '' }}<br>
                {{ $invoice->lease->tenant->phone ?? '' }}
            </p>
        </div>
        <div class="col-sm-6 text-end">
            <h6>Property & Unit:</h6>
            <p>
                {{ $invoice->lease->property->name ?? '' }}<br>
                Unit: {{ $invoice->lease->unit->unit_number ?? '-' }}
            </p>
        </div>
    </div>

    {{-- INVOICE SUMMARY TABLE --}}
    @php
        $start = \Carbon\Carbon::parse($invoice->lease->start_date);
        $end = \Carbon\Carbon::parse($invoice->lease->end_date);
        $months = round($start->floatDiffInMonths($end));
        $subtotal = $invoice->amount;
        $taxRate = 0.18; // 18%
        $taxAmount = $subtotal * $taxRate;
        $total = $subtotal - $taxAmount;
    @endphp

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 30%;">Description</th>
                <th style="width: 10%;" class="text-center">Qty</th>
                <th style="width: 10%;" class="text-center">Status</th>
                <th style="width: 15%;" class="text-end">Amount (Tsh)</th>
                <th style="width: 15%;" class="text-end">Paid (Tsh)</th>
                <th style="width: 15%;" class="text-end">Balance (Tsh)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Rent Payment for {{ $months }} Month(s)</td>
                <td class="text-center">{{ $months }}</td>
                <td class="text-center">{{ ucfirst($invoice->status) }}</td>
                <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                <td class="text-end">{{ number_format($invoice->paid_amount, 2) }}</td>
                <td class="text-end">{{ number_format($invoice->balance, 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-end">Subtotal:</th>
                <th class="text-end">{{ number_format($subtotal, 2) }}</th>
            </tr>
            <tr>
                <th colspan="6" class="text-end">VAT (18%):</th>
                <th class="text-end">{{ number_format($taxAmount, 2) }}</th>
            </tr>
            <tr>
                <th colspan="6" class="text-end">Total (Tsh):</th>
                <th class="text-end fw-bold">{{ number_format($total, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    {{-- PAYMENTS LIST --}}
    <h6 class="mt-3">Payments</h6>
    @if($invoice->payments->count())
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th style="width: 33%;">Amount (Tsh)</th>
                    <th style="width: 33%;">Method</th>
                    <th style="width: 34%;">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->payments as $payment)
                    <tr>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ ucfirst($payment->method) }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date ?? $payment->paid_at)->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No payments yet.</p>
    @endif

    <div class="text-center no-print mt-2">
        <button class="btn btn-primary" data-id="{{ $invoice->id }}"><i class="bi bi-printer"></i> Print</button>
         
        <a href="{{ route('landlord.invoices.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>
