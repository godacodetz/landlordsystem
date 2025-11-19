@extends('layouts.app')

@section('content')
{{-- ============================== --}}
{{-- CSS Libraries --}}
{{-- ============================== --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid py-3">
    <div class="card shadow-sm border-0">

        {{-- CARD HEADER --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-cash-stack" style="color:#27CCF5;"></i> Payments</h6>

            @auth
            @if(auth()->user()->role == 'landlord')
            <button class="btn btn-sm text-white" style="background-color:#27CCF5" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="bi bi-plus-circle fs-6"></i> Add Payment
            </button>
            @endif
            @endauth
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
        <div class="alert d-flex align-items-center p-2 my-2" style="background-color: rgba(213, 242, 220, 0.2); color:#155724; border-radius:5px;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert d-flex align-items-center p-2 my-2" style="background-color: rgba(255, 0, 0, 0.1); color:#721c24; border-radius:5px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
        @endif

        {{-- TABLE --}}
        <div class="table-responsive p-2">
            <table id="paymentsTable" class="table table-hover align-middle mb-0 text-center" style="font-size:.875rem;">
                <thead class="bg-light text-secondary text-uppercase small">
                    <tr>
                        <th>#</th>
                        <th>Invoice Ref</th>
                        <th>Tenant</th>
                        <th>Amount (Tsh)</th>
                        <th>Method</th>
                        <th>Paid On</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr data-id="{{ $payment->id }}">
                        <td></td>
                        <td>{{ $payment->invoice->reference ?? '-' }}</td>
                        <td>{{ $payment->invoice->lease->tenant->name ?? '-' }}</td>
                        <td>{{ number_format($payment->amount) }}</td>
                        <td>{{ ucfirst($payment->method) }}</td>
                        <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') : '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $payment->status == 'paid' ? 'success' : ($payment->status == 'due' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-white text-info py-0 px-1 viewPaymentBtn" title="View"><i class="bi bi-eye fs-6"></i></button>
                            <button class="btn btn-sm btn-white text-warning py-0 px-1 editPaymentBtn" title="Edit"><i class="bi bi-pencil-square fs-6"></i></button>
                            <button class="btn btn-sm btn-white text-danger py-0 px-1 deletePaymentBtn" title="Delete"><i class="bi bi-trash fs-6"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-muted">No payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ============================= --}}
{{-- ADD PAYMENT MODAL --}}
{{-- ============================= --}}
<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content">
      <form id="addPaymentForm" action="{{ route('payments.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h6 class="modal-title" id="addPaymentLabel"><i class="bi bi-plus-circle" style="color:#27CCF5;"></i> Add Payment</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">Invoice</label>
            <select id="invoiceSelect" name="invoice_id" class="form-select select2" required>
              <option value="">-- Select Invoice --</option>
              @foreach($invoices as $invoice)
                @if(!($invoice->balance == 0 && $invoice->status == 'paid'))
                <option value="{{ $invoice->id }}" data-balance="{{ $invoice->balance ?? 0 }}">
                  {{ $invoice->reference }} - {{ $invoice->lease->tenant->name ?? '' }}
                  (Balance: Tsh {{ number_format($invoice->balance ?? 0) }})
                </option>
                @endif
              @endforeach
            </select>
            <div id="balanceInfo" class="text-muted small mt-1"></div>
          </div>

          <div class="mb-2">
            <label class="form-label">Amount (Tsh)</label>
            <input type="number" name="amount" id="amountInput" class="form-control" required>
          </div>

          <div class="mb-2">
            <label class="form-label">Method</label>
            <select name="method" class="form-select" required>
              @foreach($methods as $method)
                <option value="{{ $method }}">{{ ucfirst($method) }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-2">
            <label class="form-label">Paid At</label>
            <input type="date" name="paid_at" class="form-control" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm text-white" style="background-color:#27CCF5;">
            <i class="bi bi-save"></i> Save Payment
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ============================= --}}
{{-- EDIT PAYMENT MODAL --}}
{{-- ============================= --}}
<div class="modal fade" id="editPaymentModal" tabindex="-1" aria-labelledby="editPaymentLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content">
      <form id="editPaymentForm">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h6 class="modal-title" id="editPaymentLabel"><i class="bi bi-pencil-square text-warning"></i> Edit Payment</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" id="editPaymentId">

          <div class="mb-2">
            <label class="form-label">Amount (Tsh)</label>
            <input type="number" name="amount" id="editAmount" class="form-control" required>
          </div>

          <div class="mb-2">
            <label class="form-label">Method</label>
            <select name="method" id="editMethod" class="form-select" required></select>
          </div>

          <div class="mb-2">
            <label class="form-label">Plan</label>
            <select name="plan_id" id="editPlan" class="form-select">
              <option value="">-- Select Plan --</option>
              @foreach($plans as $plan)
                <option value="{{ $plan->id }}">{{ $plan->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-2">
            <label class="form-label">Status</label>
            <select name="status" id="editStatus" class="form-select" required>
              <option value="due">Due</option>
              <option value="paid">Paid</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>

          <div class="mb-2">
            <label class="form-label">Paid At</label>
            <input type="date" name="paid_at" id="editPaidAt" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-info btn-sm text-white"><i class="bi bi-save"></i> Update Payment</button>
        </div>
      </form>
    </div>
  </div>
</div>
{{-- ============================= --}}
{{-- VIEW PAYMENT MODAL --}}
{{-- ============================= --}}
<div class="modal fade" id="viewPaymentModal" tabindex="-1" aria-labelledby="viewPaymentLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="viewPaymentLabel">
          <i class="bi bi-eye text-info"></i> Payment Details
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div id="paymentDetailsLoader" class="text-center my-3">
          <div class="spinner-border text-info" role="status"></div>
          <p class="mt-2">Loading...</p>
        </div>

        <div id="paymentDetailsContent" style="display:none;">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Invoice Ref:</strong> <span id="viewInvoiceRef"></span></p>
              <p><strong>Tenant:</strong> <span id="viewTenant"></span></p>
              <p><strong>Total Invoice:</strong> Tsh <span id="viewInvoiceTotal"></span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Total Paid:</strong> Tsh <span id="viewTotalPaid"></span></p>
              <p><strong>Balance:</strong> <span id="viewBalance"></span></p>
              <p><strong>Status:</strong> <span id="viewStatus" class="badge"></span></p>
            </div>
          </div>

          <hr>
          <h6 class="text-secondary mb-2">Payment History</h6>
          <div class="table-responsive">
            <table class="table table-sm table-bordered text-center">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Amount (Tsh)</th>
                  <th>Method</th>
                  <th>Paid On</th>
                </tr>
              </thead>
              <tbody id="viewPaymentList"></tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


{{-- ============================= --}}
{{-- JAVASCRIPT --}}
{{-- ============================= --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    var table = $('#paymentsTable').DataTable({
        pageLength: 10,
        responsive: true,
        language: { search: "Search:", lengthMenu: "Show _MENU_ entries" },
        columnDefs: [{ orderable: false, targets: [7] }]
    });

    table.on('order.dt search.dt', function() {
        table.column(0, {search:'applied', order:'applied'})
             .nodes().each((cell, i) => cell.innerHTML = i + 1);
    }).draw();

    $('#invoiceSelect').select2({ dropdownParent: $('#addPaymentModal'), width:'100%' });
    $('#invoiceSelect').on('change', function(){
        let balance = $(this).find(':selected').data('balance') || 0;
        $('#balanceInfo').html(balance>0?`<span class="text-success fw-semibold">Remaining Balance: Tsh ${balance.toLocaleString()}</span>`:'');
    });

    // Add Payment
    $('#addPaymentForm').on('submit', function(e){
        e.preventDefault();
        let balance = $('#invoiceSelect').find(':selected').data('balance') || 0;
        let amount = parseFloat($('#amountInput').val());
        if(amount > balance){
            return Swal.fire('Error','Amount cannot exceed remaining balance','error');
        }
        $.post($(this).attr('action'), $(this).serialize(), function(){
            Swal.fire('Success','Payment added successfully','success').then(()=>location.reload());
        }).fail(()=>Swal.fire('Error','Failed to add payment','error'));
    });

    // Edit Payment
    $('.editPaymentBtn').click(function(){
        let tr = $(this).closest('tr');
        let paymentId = tr.data('id');
        $.get(`/payments/${paymentId}/edit`, function(res){
            $('#editPaymentId').val(res.payment.id);
            $('#editAmount').val(res.payment.amount);
            $('#editPaidAt').val(res.payment.paid_at ? res.payment.paid_at.split(' ')[0] : '');
            $('#editStatus').val(res.payment.status);
            $('#editPlan').val(res.payment.plan_id);
            let methodSelect = $('#editMethod').empty();
            res.methods.forEach(method => {
                let selected = method === res.payment.method ? 'selected' : '';
                methodSelect.append(`<option value="${method}" ${selected}>${method}</option>`);
            });
            $('#editPaymentModal').modal('show');
        });
    });

    // Submit Edit Payment Form
    $('#editPaymentForm').on('submit', function(e){
        e.preventDefault();
        let paymentId = $('#editPaymentId').val();
        $.ajax({
            url: `/payments/${paymentId}`,
            type: 'PUT',
            data: $(this).serialize(),
            headers: {'X-CSRF-TOKEN':'{{ csrf_token() }}'},
            success: function(res){
                Swal.fire('Success','Payment updated successfully','success').then(()=> location.reload());
            },
            error: function(){ Swal.fire('Error','Failed to update payment','error'); }
        });
    });

     // =========================
     // View Payment
    // =========================
    $('.viewPaymentBtn').click(function(){
        let tr = $(this).closest('tr');
        let paymentId = tr.data('id');
    
        $('#viewPaymentModal').modal('show');
        $('#paymentDetailsLoader').show();
        $('#paymentDetailsContent').hide();
    
        $.get(`/payments/${paymentId}`, function(res){
            $('#paymentDetailsLoader').hide();
            $('#paymentDetailsContent').show();

            $('#viewInvoiceRef').text(res.invoice.reference ?? '-');
            $('#viewTenant').text(res.invoice.lease.tenant.name ?? '-');
            $('#viewInvoiceTotal').text(Number(res.invoice.amount).toLocaleString());
            $('#viewTotalPaid').text(Number(res.total_paid).toLocaleString());

            // Balance
            let balance = res.invoice.amount - res.total_paid;
            let balanceText = balance >= 0 
            ? `<span class="text-success">${balance.toLocaleString()}</span>` 
            : `<span class="text-danger">${balance.toLocaleString()} (Overpaid)</span>`;
           $('#viewBalance').html(balanceText);

        // Status
        let badgeClass = res.invoice.status === 'paid' ? 'bg-success' : (res.invoice.status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary');
        $('#viewStatus').attr('class', `badge ${badgeClass}`).text(res.invoice.status);

        // Payment history list
        let tbody = $('#viewPaymentList').empty();
        if(res.payments.length > 0){
            res.payments.forEach((p, i)=>{
                tbody.append(`
                    <tr>
                        <td>${i+1}</td>
                        <td>${Number(p.amount).toLocaleString()}</td>
                        <td>${p.method}</td>
                        <td>${p.paid_at ? p.paid_at.split(' ')[0] : '-'}</td>
                    </tr>
                `);
            });
        } else {
            tbody.append('<tr><td colspan="4" class="text-muted">No payments found for this invoice.</td></tr>');
        }
    }).fail(()=>{
        $('#paymentDetailsLoader').hide();
        Swal.fire('Error','Failed to fetch payment details','error');
    });
   });


    // Delete Payment
    $('.deletePaymentBtn').click(function(){
        let tr = $(this).closest('tr');
        Swal.fire({
            title:'Delete Payment?',
            text:'This action cannot be undone!',
            icon:'warning',
            showCancelButton:true,
            confirmButtonText:'Yes, Delete'
        }).then(res=>{
            if(res.isConfirmed){
                $.ajax({
                    url:`/payments/${tr.data('id')}`,
                    type:'DELETE',
                    headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    success:()=>{ table.row(tr).remove().draw(); Swal.fire('Deleted!','','success'); },
                    error:()=>Swal.fire('Error','Failed to delete payment','error')
                });
            }
        });
    });
});
</script>

<style>
.form-control, .select2-container--default .select2-selection--single {
    height: 42px !important;
    border-radius: 6px !important;
    border: 1px solid #ced4da !important;
}
.select2-selection__rendered { line-height: 40px !important; }
.select2-selection__arrow { height: 38px !important; }
.table td, .table th { vertical-align: middle !important; }
.btn-white { background-color: #fff; border: 1px solid #e9ecef; }
</style>
@endsection
