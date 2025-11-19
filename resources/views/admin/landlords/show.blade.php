@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4>Landlord: {{ $landlord->name }}</h4>

    {{-- Messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Form ya kuingiza password na kugenerate code --}}
    <form action="{{ route('landlords.generateCode', $landlord->id) }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label for="password" class="form-label">Enter Admin Password to Generate Code</label>
            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Generate Code</button>
    </form>

</div>
@endsection
