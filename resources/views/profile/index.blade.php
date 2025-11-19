@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container py-4">
    <h4 class="mb-4">Profile</h4>

    <div class="card shadow-sm p-3">
        <div class="row">
            <div class="col-md-3 text-center">
                <img src="{{ $user->photo ?? asset('assets/img/team-2.jpeg') }}" class="img-fluid rounded-circle mb-2" alt="Profile">
                <h5>{{ $user->name }}</h5>
                <p class="text-muted">{{ $user->email }}</p>
            </div>
            <div class="col-md-9">
                @if($user->role === 'admin')
                    <p><strong>Number of Landlords:</strong> {{ $landlordCount }}</p>
                    <p><strong>Total Revenue:</strong> {{ number_format($revenue,2) }}</p>

                @elseif($user->role === 'landlord')
                    <p><strong>Properties:</strong> {{ $propertiesCount }}</p>
                    <p><strong>Tenants:</strong> {{ $tenantsCount }}</p>
                    <p><strong>Total Revenue:</strong> {{ number_format($revenue,2) }}</p>

                @elseif($user->role === 'manager' || $user->role === 'cashier')
                    <p><strong>Properties:</strong> {{ $propertiesCount }}</p>
                    <p><strong>Tenants:</strong> {{ $tenantsCount }}</p>
                    <p><strong>Total Revenue:</strong> {{ number_format($revenue,2) }}</p>

                @elseif($user->role === 'tenant')
                    <p><strong>Landlord:</strong> {{ $landlord->name ?? 'N/A' }}</p>
                    <p><strong>Property:</strong> {{ $property->name ?? 'N/A' }}</p>

                    <p>
                        <strong>Lease status:</strong>
                        @if(isset($lease->end_date))
                            @php
                                $now = \Carbon\Carbon::now();
                                $end = \Carbon\Carbon::parse($lease->end_date);
                            @endphp

                            @if($end->isPast())
                                <span class="text-danger">Expired</span>
                            @else
                                @php
                                    $diff = $now->diff($end);
                                    $parts = [];

                                    if($diff->y > 0) $parts[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
                                    if($diff->m > 0) $parts[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
                                    if($diff->d >= 7) {
                                        $weeks = floor($diff->d / 7);
                                        if($weeks > 0) $parts[] = $weeks . ' week' . ($weeks > 1 ? 's' : '');
                                    }
                                    if($diff->d % 7 > 0) $parts[] = ($diff->d % 7) . ' day' . (($diff->d % 7) > 1 ? 's' : '');

                                    $remaining = implode(' ', $parts);
                                @endphp
                                <span class="text-success">{{ $remaining }} left</span>
                            @endif
                        @else
                            <span class="text-warning">Not defined</span>
                        @endif
                    </p>
                @endif

                <!-- Change Password -->
                <hr>
                <h5>Change Password</h5>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('profile.update.password') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input type="password" name="password" class="form-control" placeholder="New Password" required>
                    </div>
                    <div class="mb-2">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
