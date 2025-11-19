@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Edit Property</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('landlord.properties.update', $property) }}">
                @csrf
                @method('PUT')
                @include('landlord.properties.partials._form', ['property' => $property])
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('landlord.properties.index') }}" class="btn btn-light">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
