<!-- Add Invoice -->
<div class="modal fade" id="addInvoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <form id="addInvoiceForm">
        @csrf
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Invoice</h5>
          <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tenant</label>
            <select name="tenant_id" class="form-select select2" required>
              <option value="">Select Tenant</option>
              @foreach($tenants as $tenant)
                <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Unit</label>
            <select name="unit_id" class="form-select select2" required>
              <option value="">Select Unit</option>
              @foreach($units as $unit)
                <option value="{{ $unit->id }}">{{ $unit->unit_number }} - {{ $unit->property->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" name="amount" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Invoice Date</label>
            <input type="date" name="invoice_date" class="form-control" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" id="saveInvoiceBtn" class="btn btn-primary">
            <span class="spinner-border spinner-border-sm d-none" id="saveSpinner"></span>
            Save Invoice
          </button>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Invoice -->
<div class="modal fade" id="editInvoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title text-white"><i class="bi bi-pencil-square"></i> Edit Invoice</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="editInvoiceBody">
        <div class="text-center py-5">
          <div class="spinner-border text-warning"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- View Invoice -->
<div class="modal fade" id="viewInvoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title"><i class="bi bi-eye"></i> Invoice Details</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="viewInvoiceBody">
        <div class="text-center py-5">
          <div class="spinner-border text-info"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete -->
<div class="modal fade" id="deleteInvoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-trash"></i> Delete Invoice</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this invoice?
      </div>
      <div class="modal-footer">
        <button id="confirmDeleteInvoice" class="btn btn-danger">
          <span class="spinner-border spinner-border-sm d-none" id="deleteSpinner"></span>
          Yes, Delete
        </button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
  // Initialize Select2 inside modals
  $('.select2').select2({
    dropdownParent: $('#addInvoiceModal'),
    width: '100%',
    placeholder: "Select option"
  });

  // Save Invoice AJAX
  $('#addInvoiceForm').on('submit', function (e) {
    e.preventDefault();
    $('#saveSpinner').removeClass('d-none');
    $('#saveInvoiceBtn').prop('disabled', true);

    $.ajax({
      url: '{{ route("landlord.invoices.store") }}',
      method: 'POST',
      data: $(this).serialize(),
      success: function (res) {
        $('#saveSpinner').addClass('d-none');
        $('#saveInvoiceBtn').prop('disabled', false);
        if (res.success) {
          $('#addInvoiceModal').modal('hide');
          Swal.fire('Success', 'Invoice added successfully!', 'success');
          $('#invoices-table').load(location.href + " #invoices-table>*", "");
        } else {
          Swal.fire('Error', 'Failed to save invoice!', 'error');
        }
      },
      error: function () {
        $('#saveSpinner').addClass('d-none');
        $('#saveInvoiceBtn').prop('disabled', false);
        Swal.fire('Error', 'Something went wrong!', 'error');
      }
    });
  });

  // Edit Invoice (load into modal)
  $(document).on('click', '.editInvoice', function () {
    let id = $(this).data('id');
    $('#editInvoiceModal').modal('show');
    $('#editInvoiceBody').load('/landlord/invoices/' + id + '/edit');
  });

  // View Invoice
  $(document).on('click', '.viewInvoice', function () {
    let id = $(this).data('id');
    $('#viewInvoiceModal').modal('show');
    $('#viewInvoiceBody').load('/landlord/invoices/' + id);
  });

  // Delete Invoice
  let deleteId = null;
  $(document).on('click', '.deleteInvoice', function () {
    deleteId = $(this).data('id');
    $('#deleteInvoiceModal').modal('show');
  });

  $('#confirmDeleteInvoice').on('click', function () {
    if (!deleteId) return;
    $('#deleteSpinner').removeClass('d-none');
    $.ajax({
      url: '/landlord/invoices/' + deleteId,
      method: 'DELETE',
      data: {_token: '{{ csrf_token() }}'},
      success: function (res) {
        $('#deleteSpinner').addClass('d-none');
        if (res.success) {
          $('#invoice-' + deleteId).fadeOut();
          $('#deleteInvoiceModal').modal('hide');
          Swal.fire('Deleted!', 'Invoice has been deleted.', 'success');
        } else {
          Swal.fire('Error', 'Failed to delete invoice.', 'error');
        }
      }
    });
  });
});
</script>

<style>
.select2-container--default .select2-selection--single {
  height: 38px !important;
  padding: 5px;
  border: 1px solid #ced4da;
  border-radius: .375rem;
}
.select2-selection__rendered { line-height: 28px !important; }
.select2-selection__arrow { top: 6px !important; }
</style>
