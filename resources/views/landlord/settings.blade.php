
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
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tenants as $i=>$tenant)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $tenant->name }}</td>
            <td>{{ $tenant->email }}</td>
            <td>{{ ucfirst($tenant->status) }}</td>
            <td>
                @if($tenant->status=='active')
                <form method="POST" action="{{ route('tenant.block',$tenant->id) }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">Block</button>
                </form>
                @else
                <form method="POST" action="{{ route('tenant.unblock',$tenant->id) }}">
                    @csrf
                    <button class="btn btn-success btn-sm">Unblock</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
