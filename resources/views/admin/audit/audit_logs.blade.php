@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">
            <div class="card my-4 shadow-sm border-0">

                <div class="card-header bg-white py-3">
                    <h5 class="text-primary fw-bold m-0">
                        <i class="bi bi-shield-lock"></i> Audit Logs
                    </h5>
                </div>

                <div class="card-body px-4 pb-4">

                    <!-- Filters -->
                    <form action="{{ route('admin.audit.logs') }}" method="GET" class="row g-3 mb-4">

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Search</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" name="q" class="form-control"
                                       placeholder="Search user or action..."
                                       value="{{ request('q') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">From</label>
                            <input type="date" name="from" class="form-control"
                                   value="{{ request('from') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">To</label>
                            <input type="date" name="to" class="form-control"
                                   value="{{ request('to') }}">
                        </div>

                        <div class="col-md-2 d-grid">
                            <label class="form-label invisible">Filter</label>
                            <button class="btn btn-info">
                                <i class="bi bi-filter"></i> Filter
                            </button>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th><i class="bi bi-person"></i> User</th>
                                    <th><i class="bi bi-activity"></i> Action</th>
                                    <th><i class="bi bi-info-circle"></i> Details</th>
                                    <th><i class="bi bi-clock"></i> Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($auditLogs as $log)
                                <tr>
                                    <td>{{ $log->user->name ?? $log->user_name }}</td>
                                    <td class="fw-bold text-primary">{{ $log->action }}</td>
                                    <td class="text-muted">{{ $log->details }}</td>
                                    <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-exclamation-circle"></i> No logs found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $auditLogs->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
