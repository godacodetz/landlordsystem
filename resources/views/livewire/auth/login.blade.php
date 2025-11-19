@extends('layouts.base')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100"> 
    <div class="row justify-content-center w-100">
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header p-0 position-relative mx-3 z-index-2 text-center">
                    <div class="bg-gradient-info shadow-info border-radius-lg py-3">
                        <h4 class="text-white mb-0">Sign In</h4>
                        <img width="50" src="{{ asset('assets/img/logo-ct.png') }}" alt="logo" class="mt-2">
                        <p class="text-white mb-0">Tenant Management System</p>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label" for="email">Email address</label>
                            <input 
                                name="email" 
                                type="email" 
                                class="form-control border border-secondary rounded" 
                                id="email" 
                                placeholder="Enter your email"
                                value="{{ old('email') }}">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input 
                                name="password" 
                                type="password" 
                                class="form-control border border-secondary rounded" 
                                id="password" 
                                placeholder="Enter your password">
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>

                        <button type="submit" class="btn bg-gradient-info w-100 text-white btn-lg">Sign In</button>

                        <p class="text-center mt-3">
                            Forgot password? 
                            <a href="{{ route('password.forgot') }}" class="text-primary">Reset here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
