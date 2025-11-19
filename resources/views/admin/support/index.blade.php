@extends('layouts.app')

@section('content')
<!-- CSS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0 rounded-3">

        {{-- Card Header --}}
        <div class="card-header bg-gradient-secondary d-flex justify-content-between align-items-center py-3 px-3 rounded-3">
            <h6 class="text-white m-0"><i class="bi bi-ticket-perforated-fill me-1"></i> Support Tickets</h6>
            <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addTicketModal">
                <i class="bi bi-plus-circle"></i> Add Ticket
            </button>
        </div>

        {{-- Card Body --}}
        <div class="card-body p-3">

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('admin.support.index') }}" class="row g-3 mb-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search tickets...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">From</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">To</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100 mt-2">Filter</button>
                </div>
            </form>

            {{-- Tickets Table --}}
            <div class="table-responsive">
                <table id="ticketsTable" class="table table-hover align-middle">
                    <thead class="bg-light text-secondary text-uppercase">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->id }}</td>
                            <td>{{ $ticket->user?->name ?? 'N/A' }}</td>
                            <td>{{ $ticket->subject }}</td>
                            <td>
                                @if($ticket->status == 'open')
                                    <span class="badge bg-success">Open</span>
                                @elseif($ticket->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-secondary">Closed</span>
                                @endif
                            </td>
                            <td>{{ $ticket->created_at->format('d-m-Y H:i') }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.support.show', $ticket->id) }}" class="btn btn-sm btn-primary">View</a>
                                <button class="btn btn-sm btn-info" onclick="editTicket({{ $ticket->id }}, '{{ $ticket->subject }}', '{{ $ticket->message }}', '{{ $ticket->status }}')">Edit</button>
                                @if($ticket->status != 'closed')
                                <form action="{{ route('admin.support.close', $ticket->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Close</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No tickets found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-end">
                {{ $tickets->links() }}
            </div>
        </div> <!-- end card-body -->
    </div> <!-- end card -->
</div> <!-- end container -->

{{-- Add Ticket Modal --}}
<div class="modal fade" id="addTicketModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.support.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" required>
                    <label class="form-label mt-2">Message</label>
                    <textarea name="message" class="form-control" rows="4" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-dark">Save Ticket</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Edit Ticket Modal --}}
<div class="modal fade" id="editTicketModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editTicketForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" id="editSubject" class="form-control" required>
                    <label class="form-label mt-2">Message</label>
                    <textarea name="message" id="editMessage" class="form-control" rows="4" required></textarea>
                    <label class="form-label mt-2">Status</label>
                    <select name="status" id="editStatus" class="form-select">
                        <option value="open">Open</option>
                        <option value="pending">Pending</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-dark">Update Ticket</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function() {
    $('#ticketsTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthMenu: [5, 10, 25, 50],
        pageLength: 10,
        ordering: true,
        columnDefs: [{ orderable: false, targets: 5 }]
    });

    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({ dropdownParent: $(this) });
    });
});

function editTicket(id, subject, message, status){
    document.getElementById('editSubject').value = subject;
    document.getElementById('editMessage').value = message;
    document.getElementById('editStatus').value = status;
    document.getElementById('editTicketForm').action = '/admin/support/update/' + id;
    new bootstrap.Modal(document.getElementById('editTicketModal')).show();
}
</script>

@endsection
