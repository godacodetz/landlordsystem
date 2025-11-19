<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InvoicesExport implements FromCollection, WithHeadings
{
    protected $invoices;

    public function __construct($invoices)
    {
        $this->invoices = $invoices;
    }

    public function collection()
    {
        return $this->invoices->map(function ($invoice) {
            return [
                'Invoice #'     => $invoice->invoice_number,
                'Tenant'        => $invoice->tenant->user->name ?? 'N/A',
                'Amount (TZS)'  => $invoice->amount,
                'Status'        => ucfirst($invoice->status),
                'Due Date'      => $invoice->due_date ? $invoice->due_date->format('d M Y') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Invoice #', 'Tenant', 'Amount (TZS)', 'Status', 'Due Date'];
    }
}
