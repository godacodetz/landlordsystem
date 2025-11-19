@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-person me-2"></i> Tenant Details
                    </h5>
                    <div>
                        <a href="{{ route('manager.tenants.edit', $tenant->user_id) }}" class="btn btn-sm btn-light">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <a href="{{ route('manager.tenants.index') }}" class="btn btn-sm btn-light">
                            <i class="bi bi-arrow-left-circle"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Name:</dt>
                        <dd class="col-sm-9">{{ $tenant->user->name }}</dd>

                        <dt class="col-sm-3">Phone:</dt>
                        <dd class="col-sm-9">{{ $tenant->user->phone }}</dd>

                        <dt class="col-sm-3">Email:</dt>
                        <dd class="col-sm-9">{{ $tenant->user->email }}</dd>

                        <dt class="col-sm-3">Unit:</dt>
                        <dd class="col-sm-9">{{ $tenant->unit->unit_number ?? 'N/A' }}</dd>

                        <dt class="col-sm-3">Property:</dt>
                        <dd class="col-sm-9">{{ $tenant->unit->property->name ?? 'N/A' }}</dd>
                    </dl>
                </div>

                {{-- Lease Information --}}
                @if(isset($tenant->lease) && $tenant->lease)
                <div class="card-body border-top">
                    <h6 class="text-muted mb-3"><i class="bi bi-file-text me-2"></i> Lease Information</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Start Date:</dt>
                        <dd class="col-sm-9">{{ \Carbon\Carbon::parse($tenant->lease->start_date)->format('d M Y') }}</dd>

                        <dt class="col-sm-3">End Date:</dt>
                        <dd class="col-sm-9">{{ \Carbon\Carbon::parse($tenant->lease->end_date)->format('d M Y') }}</dd>

                        <dt class="col-sm-3">Rent:</dt>
                        <dd class="col-sm-9">{{ number_format($tenant->unit->rent_amount,0) }} TZS / month</dd>

                        <dt class="col-sm-3">Status:</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $tenant->lease->status == 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($tenant->lease->status) }}
                            </span>
                        </dd>
                    </dl>
                    <div class="mt-3">
                        <a href="{{ route('manager.leases.downloadContract', $tenant->leases()->latest()->first()->id) }}" 
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download"></i> Download Contract (PDF)
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
