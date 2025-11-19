@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    
    {{-- Stats cards --}}
    @include('admin.partials.stats-cards')

    {{-- Charts --}}
    <div class="row mt-4">
        @include('admin.partials.chart-landlord-payment')
        @include('admin.partials.chart-payment-method')
        @include('admin.partials.chart-complains')
    </div>

    {{-- Table + Configurations --}}
    <div class="row mb-4">
        @include('admin.partials.table-properties')
        @include('admin.partials.config-overview')
    </div>
</div>
@endsection

@push('js')
    @include('admin.partials.scripts')
@endpush
