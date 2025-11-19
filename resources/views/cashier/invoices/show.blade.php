@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="a4-page mx-auto my-4">
    <div class="card shadow-sm border-0 invoice-paper">
        <!-- Header -->
        <div class="card-header bg-white text-center border-bottom-0">
            <h3 class="mb-1">{{ $invoice->landlord->busness_name ?? config('app.name') }}</h3>
            <small class="d-block">{{ $invoice->landlord->location ?? '' }}</small>
            <small class="d-block">{{ $invoice->landlord->phone ?? '' }} | {{ $invoice->landlord->email ?? '' }}</small>
        </div>

        <div class="card-body">
            <h4 class="text-center mb-4">INVOICE</h4>

            <!-- Bill To & Invoice Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <strong>Bill To:</strong><br>
                    {{ $invoice->tenant->user->name ?? '' }}<br>
                    {{ $invoice->tenant->user->location ?? '' }}
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-1"><strong>Invoice #:</strong> {{ $invoice->reference }}</p>
                    <p class="mb-1"><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</p>
                    <p class="mb-1"><strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</p>
                </div>
            </div>

            <!-- Items Table -->
            <table class="table table-bordered table-sm">
                <thead class="table-light text-center">
                    <tr>
                        <th style="width:5%;">#</th>
                        <th style="width:55%;">Item & Description</th>
                        <th style="width:10%;" class="text-end">Qty</th>
                        <th style="width:15%;" class="text-end">Rate</th>
                        <th style="width:15%;" class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            {{ $invoice->description ?? 'Rent / Service for unit' }}<br>
                            Property: {{ $invoice->property->name ?? 'Not assigned' }}<br>
                            {{ $invoice->landlord->location ?? '' }}
                        </td>
                        <td class="text-end">{{ $invoice->quantity ?? 1 }}</td>
                        <td class="text-end">{{ number_format($invoice->rate ?? $invoice->amount,2) }}</td>
                        <td class="text-end">{{ number_format($invoice->amount,2) }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Totals -->
            <div class="row mt-3">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td class="text-end"><strong>Sub Total:</strong></td>
                            <td class="text-end">{{ number_format($invoice->amount,2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end"><strong>Payment Made:</strong></td>
                            <td class="text-end">{{ number_format($invoice->payments_total ?? 0,2) }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-end"><strong>Balance Due:</strong></td>
                            <td class="text-end">{{ number_format($invoice->balance_due ?? $invoice->amount,2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-4">
                <p>We appreciate your business and look forward to serving you again soon.<br>
                <em>Thank you for choosing {{ $invoice->landlord->busness_name ?? config('app.name') }}.</em></p>

                <a href="{{ route('cashier.invoices.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Invoices
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* A4 Paper size */
.a4-page {
    width: 210mm;
    min-height: 297mm;
    padding: 20mm;
    background: #fff;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.invoice-paper {
    border-radius: 0.5rem;
    font-family: 'DejaVu Sans', sans-serif;
    padding: 30px;
}
.table th, .table td {
    vertical-align: middle;
}
.table-sm th, .table-sm td {
    padding: 0.5rem 0.75rem;
}
/* Print settings */
@media print {
    body, .a4-page {
        width: 210mm;
        min-height: 297mm;
        box-shadow: none;
        margin: 0;
        padding: 0;
    }
}
</style>
@endsection
