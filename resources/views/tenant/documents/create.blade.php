@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h4 class="mb-4">Upload New Document</h4>

    {{-- Onyesha errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tenant.documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Document Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="lease_id" class="form-label">Select Lease / Property</label>
            <select name="lease_id" id="lease_id" class="form-select" required>
                <option value="">-- Select --</option>
                @foreach($leases as $lease)
                    <option value="{{ $lease->id }}" @if(old('lease_id') == $lease->id) selected @endif>
                        {{ $lease->property->name ?? 'Lease #'.$lease->id }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">Choose File</label>
            <input type="file" name="file" id="file" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="{{ route('tenant.documents.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
