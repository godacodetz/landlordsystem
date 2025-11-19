@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3 text-warning">Inactive Tenants</h3>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Unit</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tenants as $i => $tenant)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $tenant->name }}</td>
                    <td>{{ $tenant->email }}</td>
                    <td>{{ $tenant->phone }}</td>
                    <td>{{ $tenant->unit->unit_number ?? '-' }}</td>
                    <td>{{ ucfirst($tenant->status) }}</td>
                    <td>
                        <a href="{{ route('manager.tenants.edit', $tenant->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('manager.tenants.destroy', $tenant->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this tenant?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No inactive tenants found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $tenants->links() }}
</div>
@endsection
