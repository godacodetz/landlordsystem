
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $i=>$user)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ ucfirst($user->role) }}</td>
            <td>{{ ucfirst($user->status) }}</td>
            <td>
                @if($user->status=='active')
                <form method="POST" action="{{ route('admin.user.block',$user->id) }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">Block</button>
                </form>
                @else
                <form method="POST" action="{{ route('admin.user.unblock',$user->id) }}">
                    @csrf
                    <button class="btn btn-success btn-sm">Unblock</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
