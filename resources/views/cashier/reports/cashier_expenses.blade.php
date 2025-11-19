@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Cashier Expenses Report</h5>
            
            <div class="d-flex gap-2">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                    <i class="bi bi-plus-circle"></i> Add Expense
                </button>

                <a href="{{ route('cashier.report.cashier_expenses_pdf') }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf"></i> Download PDF
                </a>
            </div>
        </div>

        <div class="card-body">
            <h6 class="text-center mb-3">{{ $landlordBusinessName ?? 'Business Name' }}</h6>

            <div class="table-responsive">
                <table id="expensesTable" class="table table-hover table-striped table-bordered align-middle mb-0" style="font-size:.875rem;">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Property</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $index => $expense)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $expense->title ?? '-' }}</td>
                            <td>{{ $expense->description ?? 'Expenses for ' . ($expense->title ?? '-') }}</td>
                            <td>{{ $expense->property->name ?? '-' }}</td>
                            <td>{{ $expense->type ?? '-' }}</td>
                            <td class="text-end">{{ number_format($expense->amount ?? 0, 2) }}</td>
                            <td>{{ $expense->created_at ? $expense->created_at->format('d-m-Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No expenses found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">Total Expenses</td>
                            <td class="text-end">{{ number_format($totalExpenses ?? 0, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Add Expense Modal --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md"> {{-- medium size for better focus --}}
    <div class="modal-content">
      <form id="addExpenseForm" action="{{ route('cashier.expenses.store') }}" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title" id="addExpenseModalLabel">
            <i class="bi bi-plus-circle"></i> Add New Expense
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          {{-- Vertical layout form --}}
          <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
              <option value="">Select Type</option>
              <option value="Nyumba">Maintenance</option>
              <option value="system">Subscription</option>
              <option value="User">Daily Uses</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="2" class="form-control" placeholder="Enter short description..."></textarea>
          </div>

          <div class="mb-3">
            <label for="property_id" class="form-label">Property</label>
            <select name="property_id" id="property_id" class="form-select" required>
              <option value="">Select Property</option>
              @foreach($properties as $property)
                <option value="{{ $property->id }}">{{ $property->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="amount" class="form-label">Amount (TZS)</label>
            <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Cancel
          </button>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Save Expense
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


{{-- DataTable + AJAX Submit --}}
<script>
$(document).ready(function () {
    $('#expensesTable').DataTable({
        "lengthMenu": [ 10, 20, 50, 100],
        "pagingType": "full_numbers",
        "language": {
            "lengthMenu": "Show _MENU_ entries per page",
            "search": "Search:",
            "paginate": { "first": "<<", "last": ">>", "next": ">", "previous": "<" }
        },
        "columnDefs": [{ "className": "text-end", "targets": [5] }]
    });

    // Handle Add Expense Form (AJAX)
    $('#addExpenseForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                alert('Expense added successfully!');
                location.reload();
            },
            error: function (xhr) {
                alert('Failed to add expense: ' + (xhr.responseJSON?.message || 'Unknown error.'));
            }
        });
    });
});
</script>
@endsection
