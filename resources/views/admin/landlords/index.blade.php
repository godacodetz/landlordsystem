@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0 fw-bold">Manage Landlords</h6>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.landlords.create') }}">
                <i class="bi bi-plus-lg"></i> Add New
            </a>
        </div>

        <div class="px-3 pt-3">
            @if(session('success'))
                <div class="alert  alert-dismissible fade show" style = "background-color: #d4edda; color: #155724;">{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-dismissible fade show" style = "background-color: #cec8c8ff; color: #8a1a25ff;">{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
            <div class="table-responsive p-2">
                <table id="landlordsTable" class="table table-hover align-middle mb-0" style="font-size: .875rem;">
                    <thead class="bg-light">
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Business Name</th>
                            <th>Code</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($landlords as $landlord)
                            <tr>
                                <td><img src="{{ $landlord->photo ? asset('storage/'.$landlord->photo) : asset('assets/img/team-2.jpeg') }}" class="avatar avatar-sm me-2 border-radius-lg"></td>
                                <td>{{ $landlord->name }}</td>
                                <td class="text-center">{{ $landlord->email }}</td>
                                <td class="text-center">{{ ucfirst($landlord->busness_name) }}</td>
                                <td class="text-center">
                                    @if($landlord->code_id)
                                        <button type="button" class="btn btn-secondary btn-sm reveal-btn text-lowercase"  data-id="{{ $landlord->id }}">
                                            <i class="bi bi-eye"></i> View Code
                                        </button>
                                    @else
                                        <span class="text-muted text-lowercase">N/A</span>
                                    @endif
                                </td>
                                <td class="text-center text-lowercase">
                                    <span class="badge bg-{{ $landlord->status == 'active' ? 'success' : 'warning' }}">
                                        {{ ucfirst($landlord->status) }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $landlord->created_at->format('d/m/Y') }}</td>
                                <td class="text-center ">
                                    <a href="{{ route('admin.landlords.edit',$landlord->id) }}" class="btn btn-success btn-sm"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('admin.landlords.destroy',$landlord->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                    <button type="button" class="btn btn-info btn-sm gen-code-btn text-lowercase" data-id="{{ $landlord->id }}">
                                        <i class="bi bi-qr-code"></i> Gen Code
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="passwordModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" id="passwordForm">@csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Enter Admin Password</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="password" name="password" class="form-control" placeholder="Admin password" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Continue</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function(){
    $('#landlordsTable').DataTable({"pageLength":10,"columnDefs":[{"orderable":false,"targets":[0,4,7]}]});

    $('.gen-code-btn').click(function(){
        var id = $(this).data('id');
        $('#passwordForm').attr('action','/admin/landlords/'+id+'/generate-code');
        var myModal = new bootstrap.Modal(document.getElementById('passwordModal'));
        myModal.show();
    });

    $('.reveal-btn').click(function(){
        var id = $(this).data('id');
        $('#passwordForm').attr('action','/admin/landlords/'+id+'/reveal-code');
        var myModal = new bootstrap.Modal(document.getElementById('passwordModal'));
        myModal.show();
    });
});
</script>
@endsection
