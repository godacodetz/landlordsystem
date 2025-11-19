@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 12px;
        color: #000;
    }

    .invoice-container {
        width: 210mm; 
        min-height: 297mm; 
        padding: 20mm;
        margin: auto;
        background: #fff;
    }

    .text-end { text-align: right; }
    .text-center { text-align: center; }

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
    }

    th {
        background: #f2f2f2;
    }

    /* Print-specific styles */
    @media print {
        body {
            font-size: 11pt;
        }

        .invoice-container {
            padding: 10mm;
            margin: 0;
            width: auto;
            min-height: auto;
        }

        .no-print {
            display: none; /* Hide buttons during print */
        }
    }
</style>

<div class="container py-4">
    <div class="text-end mb-3 no-print">
    <a href="{{ route('manager.invoices.download', $invoice->id) }}" class="btn btn-success">
    <i class="bi bi-download"></i> Download PDF
</a>
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Print
    </button>
</div>

    <div class="invoice-container">
        <div class="text-center mb-4">
             <h3>{{ $invoice->landlord->busness_name ?? config('app.name') }}</h3>
                <p>
                     {{ $invoice->landlord->location ?? '' }}<br>
                </p>
                <p>
                    {{ $invoice->landlord->phone ?? '' }} |
                    {{ $invoice->landlord->email ?? '' }}
                </p>
           </div>


        <h4 class="text-center">INVOICE</h4>

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Bill To:</strong><br>
                {{ $invoice->tenant->user->name ?? '' }}<br>
                {{ $invoice->tenant->user->location ?? '' }}
            </div>
            <div class="col-md-6 text-end">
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
                @forelse($invoice->items ?? [] as $i => $item)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $invoice->description ?? 'Rent / Service for unit ' }} 
                        {{ $invoice->tenant->unit->unit_number ?? 'That will be assigned soon' }}<br> Property 
                        {{ $invoice->property->name ?? 'That will be assigned soon' }}  
                        {{ $invoice->landlord->location?? '' }}
                    </td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">{{ number_format($item->rate,2) }}</td>
                    <td class="text-end">{{ number_format($item->amount,2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No items found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-end mt-3">
            <p><strong>Sub Total:</strong> {{ number_format($invoice->sub_total,2) }}</p>
            <p><strong>Payment Made:</strong> -{{ number_format($invoice->payments_total,2) }}</p>
            <p><strong>Balance Due:</strong> {{ number_format($invoice->balance_due,2) }}</p>
        </div>

        <p class="mt-4">We appreciate your business and look forward to serving you again soon.</p>
    </div>
</div>
@endsection
