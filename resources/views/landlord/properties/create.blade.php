@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Create Property</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('landlord.properties.store') }}">
                @csrf
                @include('landlord.properties.partials._form', ['property' => null])
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('landlord.properties.index') }}" class="btn btn-light">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
