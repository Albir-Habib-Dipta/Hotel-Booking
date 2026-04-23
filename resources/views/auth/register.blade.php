@extends('layouts.app')
@section('title', 'Register - LuxStay Hotel')

@push('styles')
<style>
    .auth-wrapper {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1a3c5e 0%, #2d6a9f 100%);
        padding: 40px 0;
    }
    .auth-card { border-radius: 16px; overflow: hidden; max-width: 520px; width: 100%; }
    .auth-header { background: var(--primary); color: white; padding: 2rem; text-align: center; }
    .auth-header i { font-size: 2.5rem; color: var(--accent); margin-bottom: .5rem; }
    .auth-body { padding: 2rem; }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 .2rem rgba(201,168,76,.25); }
    .btn-register { background: var(--accent); color: white; font-weight: 600; padding: .75rem; }
    .btn-register:hover { background: #b8933e; color: white; }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card auth-card shadow-lg">
                    <div class="auth-header">
                        <div><i class="fas fa-user-plus"></i></div>
                        <h4 class="mb-0 fw-bold">Create Account</h4>
                        <p class="small mb-0 mt-1" style="opacity:.75">Join LuxStay Hotel today</p>
                    </div>
                    <div class="auth-body">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" placeholder="your name" required autofocus>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" placeholder="you@example.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone text-muted"></i></span>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Minimum 8 characters" required>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control"
                                           placeholder="Repeat your password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-register w-100 mb-3">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>

                            <p class="text-center text-muted small mb-0">
                                Already have an account?
                                <a href="{{ route('login') }}" class="fw-semibold" style="color:var(--primary)">Login here</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
