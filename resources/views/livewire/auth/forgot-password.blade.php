@extends('layouts.base')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="row justify-content-center w-100">
        <div class="col-lg-4 col-md-8 col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header p-0 position-relative mx-3 z-index-2 text-center">
                    <div class="bg-gradient-info shadow-info border-radius-lg py-3">
                        <h4 class="text-white font-weight-bolder mb-0">Forget password</h4>
                        <img width="50" src="{{ asset('assets/img/logo-ct.png') }}" alt="main_logo" class="mt-2">
                        <p class='text-light mb-0'>You will receive an e-mail in maximum 60 seconds</p>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Alerts --}}
                    @if (Session::has('status'))
                        <div class="alert alert-success alert-dismissible text-white" role="alert">
                            <span class="text-sm">{{ Session::get('status') }}</span>
                            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @elseif (Session::has('email'))
                        <div class="alert alert-danger alert-dismissible text-white" role="alert">
                            <span class="text-sm">{{ Session::get('email') }}</span>
                            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if (Session::has('demo'))
                        <div class="alert alert-danger alert-dismissible text-white" role="alert">
                            <span class="text-sm">{{ Session::get('demo') }}</span>
                            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form wire:submit="show">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input wire:model.live="email" type="email" class="form-control border border-secondary rounded">
                            @error('email') <p class='text-danger inputerror'>{{ $message }} </p> @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn bg-gradient-info w-100 my-3">Send</button>
                        </div>

                        <p class="mt-3 text-sm text-center">
                            Don't have an account?
                            <a href="{{ route('login') }}" class="text-info font-weight-bold">Sign in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
