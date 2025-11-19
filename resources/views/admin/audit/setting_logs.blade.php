@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">

            <div class="card my-4 shadow-sm border-0">

               

                <div class="card-body px-4 pb-4">

                    <!-- Filters -->
                    <form action="{{ route('admin.setting.logs') }}" method="GET" class="row g-3 mb-4">
                        
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Search</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" name="q" class="form-control"
                                       placeholder="Setting name or action..."
                                       value="{{ request('q') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">From</label>
                            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold">To</label>
                            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                        </div>

                        <div class="col-md-2 d-grid">
                            <label class="form-label invisible">Filter</label>
                            <button class="btn btn-info">
                                <i class="bi bi-filter-circle"></i> Filter
                            </button>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th><i class="bi bi-gear-wide-connected"></i> Setting</th>
                                    <th><i class="bi bi-activity"></i> Action</th>
                                    <th><i class="bi bi-info-circle"></i> Details</th>
                                    <th><i class="bi bi-calendar3"></i> Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($settingLogs as $log)
                                <tr>
                                    <td class="fw-semibold">{{ $log->setting_name }}</td>
                                    <td>{{ $log->action }}</td>
                                    <td class="text-muted">{{ $log->details }}</td>
                                    <td>{{ $log->created_at->format('d M Y - H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-exclamation-circle"></i> No logs found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $settingLogs->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
