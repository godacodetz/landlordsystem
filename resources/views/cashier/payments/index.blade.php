@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-2">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
      <h6 class="mb-0"><i class="bi bi-cash-coin"></i> All Payments</h6>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('cashier.payments.export', ['format' => 'csv']) }}" class="btn btn-outline-primary btn-sm">
          <i class="bi bi-file-earmark-spreadsheet"></i> CSV
        </a>
        <a href="{{ route('cashier.payments.export', ['format' => 'pdf']) }}" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-file-pdf"></i> PDF
        </a>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#newPaymentModal">
          <i class="bi bi-plus-circle"></i> New Payment
        </button>
      </div>
    </div>

    <div class="card-body">
      {{-- Filters --}}
      <div class="row mb-3">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-bold"><i class="bi bi-person"></i> Tenant</label>
          <select id="tenantSelect" class="form-select">
            <option value="">-- Select Tenant --</option>
            @foreach($tenants as $tenant)
              <option value="{{ $tenant->user_id }}">{{ $tenant->user->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-bold"><i class="bi bi-receipt"></i> Invoice</label>
          <select id="invoiceSelect" class="form-select">
            <option value="">-- Select Invoice --</option>
          </select>
        </div>
      </div>

      <div class="table-responsive">
        <table id="paymentsTable" class="table table-hover align-middle mb-0" style="font-size: .875rem;">
          <thead class="bg-light text-secondary">
            <tr>
              <th>#</th>
              <th>Invoice</th>
              <th>Tenant</th>
              <th>Amount</th>
              <th>Method</th>
              <th>Paid Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($payments as $i => $payment)
              <tr data-tenant="{{ $payment->invoice->lease->tenant->id ?? '' }}" data-invoice="{{ $payment->invoice->id ?? '' }}">
                <td>{{ ($payments->currentPage()-1)*$payments->perPage() + $i + 1 }}</td>
                <td>{{ $payment->invoice->reference ?? '-' }}</td>
                <td>{{ $payment->invoice->lease->tenant->name ?? '-' }}</td>
                <td class="text-success fw-bold">{{ number_format($payment->amount, 0) }} TZS</td>
                <td>{{ ucfirst($payment->method) }}</td>
                <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y H:i') : '-' }}</td>
                <td>
                  <span class="badge bg-{{ $payment->status=='paid'?'success':'warning' }}">
                    {{ ucfirst($payment->status) }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- New Payment Modal (VERTICAL LAYOUT) --}}
<div class="modal fade" id="newPaymentModal" tabindex="-1" aria-labelledby="newPaymentLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="newPaymentLabel"><i class="bi bi-cash-stack"></i> Add Payment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body px-4">
          <div class="mb-3">
            <label class="form-label fw-bold">Select Invoice</label>
            <select name="invoice_id" id="invoice_id_modal" class="form-select" required>
              <option value="">-- Select Invoice --</option>
              @foreach($invoices as $invoice)
                <option value="{{ $invoice->id }}" data-amount="{{ $invoice->amount }}">
                  Invoice #{{ $invoice->id }} - {{ $invoice->lease->tenant->name ?? 'No tenant' }} 
                  ({{ number_format($invoice->amount, 0) }} TZS)
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Payment Method</label>
            <select name="method" class="form-select" required>
              @foreach($methods as $method)
                <option value="{{ $method }}">{{ ucfirst($method) }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Amount</label>
            <input type="number" step="0.01" id="amount_display_modal" class="form-control" readonly>
            <input type="hidden" name="amount" id="amount_modal" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Paid At (optional)</label>
            <input type="date" name="paid_at" id="paid_at_modal" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Cancel
          </button>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Submit Payment
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
  let table = $('#paymentsTable').DataTable({
    paging: true,
    searching: true,
    ordering: true,
    lengthMenu: [5, 10, 25, 50],
    pageLength: 10,
    pagingType: "full_numbers",
    language: {
      paginate: { first: "<<", last: ">>", next: ">", previous: "<" }
    }
  });

  const allPayments = @json($payments->map(function($p){
    return [
      'tenant_id' => $p->invoice->tenant->user_id ?? null,
      'invoice_id' => $p->invoice->id ?? null,
      'invoice_ref' => $p->invoice->reference ?? null
    ];
  }));

  $('#tenantSelect').on('change', function(){
    const tenantId = $(this).val();
    let invoiceSelect = $('#invoiceSelect');
    invoiceSelect.empty().append('<option value="">-- Select Invoice --</option>');

    if(tenantId){
      const invoices = allPayments.filter(p => p.tenant_id == tenantId);
      invoices.forEach(inv=>{
        invoiceSelect.append(`<option value="${inv.invoice_id}">${inv.invoice_ref}</option>`);
      });
    }

    table.columns(2).search( tenantId ? $('#tenantSelect option:selected').text().split(' (')[0] : '' ).draw();
  });

  $('#invoiceSelect').on('change', function(){
    const invoiceRef = $(this).find('option:selected').text();
    table.columns(1).search(invoiceRef !== '-- Select Invoice --' ? invoiceRef : '').draw();
  });

 // Optional: disable submit button kama amount = 0
$('#invoice_id_modal').on('change', function(){
    let amount = this.options[this.selectedIndex].dataset.amount ?? '';
    $('#amount_modal').val(amount);
    $('#amount_display_modal').val(amount);

    if(amount <= 0){
        $('#newPaymentModal button[type="submit"]').prop('disabled', true);
    } else {
        $('#newPaymentModal button[type="submit"]').prop('disabled', false);
    }
});


  // ✅ SweetAlert Auto Messages
  @if(session('success'))
    Swal.fire({
      icon: 'success',
      title: 'Success',
      text: '{{ session('success') }}',
      timer: 3000,
      showConfirmButton: false
    });
  @endif

  @if($errors->any())
    Swal.fire({
      icon: 'error',
      title: 'Error',
      html: '{!! implode("<br>", $errors->all()) !!}',
      timer: 4000,
      showConfirmButton: false
    });
  @endif
});
</script>
@endsection
