@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container">
    <h2>Edit Setting: {{ $setting->key }}</h2>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('settings.update', $setting->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Key</label>
                    <input type="text" class="form-control" value="{{ $setting->key }}" disabled>
                </div>

                <div class="mb-3">
                    <label>Value</label>
                    <input type="text" name="value" class="form-control" value="{{ old('value', $setting->value) }}">
                    @error('value')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
