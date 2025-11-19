@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="container-fluid py-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0"><i class="bi bi-people fs-7" style="color:#27CCF5"></i> Users</h6>
            <button class="btn btn-sm" style="background-color:#27CCF5" data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="bi bi-plus-circle fs-6"></i> New User
            </button>
        </div>

        @if(session('success'))
            <div class="alert d-flex align-items-center p-2 my-2" 
              style="background-color: rgba(213, 242, 220, 0.1); color: #d1e3d6ff; border-radius: 5px;">
                <i class="bi bi-check-circle-fill me-2" style="font-size: 1.2rem;"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert d-flex align-items-center p-2 my-2" style="background-color: rgba(228, 223, 224, 0.1); color: #721c24; border-radius: 5px;">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.2rem;"></i>
             {{ session('error') }}
    </div>
        @endif

        @if($users->count() > 0)
            <div class="table-responsive p-2">
                <table id="usersTable" class="table table-hover align-middle mb-0" style="font-size: .875rem;">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>{{ ucfirst($user->status) }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-white text-dark py-0 px-1" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}" title="Edit">
                                    <i class="bi bi-pencil-square fs-6"></i>
                                </button>
                                <form action="{{ route('landlord.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-white text-danger py-0 px-1" title="Delete">
                                        <i class="bi bi-trash fs-6"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- Edit User Modal --}}
                        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserLabel{{ $user->id }}" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                              <form action="{{ route('landlord.users.update', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                  <h6 class="modal-title" id="editUserLabel{{ $user->id }}"><i class="bi bi-pencil-square" style="color:#27CCF5"></i> Edit User</h6>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    @if($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="mb-2">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Role</label>
                                        <select name="role" class="form-select" required>
                                            <option value="">Select Role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role }}" {{ old('role', $user->role)==$role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Password <small class="text-muted">(leave blank to keep current)</small></label>
                                        <input type="password" name="password" class="form-control">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" name="password_confirmation" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="submit" class="btn" style="background-color:#27CCF5; color:#fff">
                                    <i class="bi bi-save"></i> Update User
                                  </button>
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="bi bi-x-circle"></i> Cancel
                                  </button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info m-2 py-1">
                <i class="bi bi-info-circle"></i> No users found.
            </div>
        @endif
    </div>
</div>

{{-- Create User Modal --}}
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('landlord.users.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h6 class="modal-title" id="createUserLabel"><i class="bi bi-person-plus" style="color:#27CCF5"></i> Create User</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @if($errors->any())
                <div class="alert d-flex align-items-center p-2" style="background-color: rgba(255, 0, 0, 0.1); color: #b71c1c; border-radius: 5px;">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.2rem;"></i> 
                <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="mb-2">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
            </div>
            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            </div>
            <div class="mb-2">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
            <div class="mb-2">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">Select Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ old('role')==$role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn" style="background-color:#27CCF5; color:#fff">
            <i class="bi bi-save"></i> Save User
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        paging: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        info: true,
        searching: true,
        columnDefs: [
            { orderable: false, targets: [6] }
        ]
    });

    // Auto open modal if validation error exists
    @if($errors->any() && old('edit_user_id'))
        var editId = "{{ old('edit_user_id') }}";
        $('#editUserModal'+editId).modal('show');
    @elseif($errors->any())
        $('#createUserModal').modal('show');
    @endif
});
</script>
@endsection
