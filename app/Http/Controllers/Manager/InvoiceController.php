<?php

namespace App\Http\Controllers\Manager;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


class InvoiceController extends Controller
{
    protected function landlordCode()
    {
        return Auth::user()->code_id;
    }

    public function unpaid()
    {
        $invoices = Invoice::whereHas('tenant', function($q) {
            $q->where('code_id', $this->landlordCode());
        })
        ->where('status', 'unpaid')
        ->where('deleted_at', null)
        ->latest()
        ->get();

        return view('manager.invoices.unpaid', compact('invoices'));
    }




    public function paid()
    {
        $invoices = Invoice::whereHas('tenant', function($q) {
            $q->where('code_id', $this->landlordCode());
        })
        ->where('status', 'paid')
        ->latest()
        ->get();

        return view('manager.invoices.paid', compact('invoices'));
    }

    public function partial()
    {
        $invoices = Invoice::whereHas('tenant', function($q) {
            $q->where('code_id', $this->landlordCode());
        })
        ->where('status', 'partial')
        ->latest()
        ->get();

        return view('manager.invoices.partial', compact('invoices'));
    }
    public function print(Invoice $invoice)
    {
        // unaweza ku-return view ya invoice au Dompdf kwa print
        return view('manager.invoices.print', [
            'invoice' => $invoice,
        ]);
    }

  public function downloadPDF($id)
{
    // Pata invoice tu bila items
    $invoice = Invoice::with('tenant.user','landlord')->findOrFail($id);

    $pdf = Pdf::loadView('manager.invoices.show', compact('invoice'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('Invoice-'.$invoice->reference.'.pdf');
}

public function downloadPaidPDF($id)
{
    // hakikisha invoice ni paid
    $invoice = Invoice::with('tenant.user','landlord')
        ->where('status','paid')
        ->findOrFail($id);

    $pdf = Pdf::loadView('manager.invoices.print_paid_pdf', compact('invoice'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('Paid-Invoice-'.$invoice->reference.'.pdf');
}
   public function viewPaidInvoice(Invoice $invoice)
{
    return view('manager.invoices.view_paid_invoice', compact('invoice'));
}
public function edit($id)
{
    $invoice = Invoice::findOrFail($id);

    return view('manager.invoices.edit', compact('invoice'));
}
public function update(Request $request, $id)
{
    $invoice = Invoice::findOrFail($id);

    $request->validate([
        'due_date' => 'required|date|after_or_equal:invoice_date',
        'amount'   => 'required|numeric|min:0',
    ]);

    $invoice->due_date = $request->due_date;
    $invoice->amount = $request->amount;
    $invoice->balance = $request->amount - ($invoice->amount - $invoice->balance);
    $invoice->save();

    return redirect()->route('manager.invoices.unpaid')
                     ->with('success', 'Invoice updated successfully.');


}
public function destroy($id)
{
    $invoice = Invoice::findOrFail($id);
    $invoice->delete();

    return redirect()->route('manager.invoices.unpaid')
                     ->with('success', 'Invoice deleted successfully.');
}

    public function unpaidshow($id)
{
    $invoice = Invoice::with('tenant.user')->findOrFail($id);
    return view('manager.invoices.unpaidshow', compact('invoice'));
}
}

