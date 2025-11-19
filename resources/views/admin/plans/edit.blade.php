@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h6>Edit Plan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Plan Name</label>
                            <input type="text" name="name" value="{{ old('name', $plan->name) }}" 
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price (Tsh)</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $plan->price) }}" 
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="duration" class="form-label">Duration (days)</label>
                            <input type="number" name="duration" value="{{ old('duration', $plan->duration) }}" 
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $plan->description) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success">Update Plan</button>
                        <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
