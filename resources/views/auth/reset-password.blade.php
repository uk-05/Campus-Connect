@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="cc-auth-card row g-0">
            <div class="col-md-5 cc-auth-banner d-none d-md-flex">
                <div>
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-4">
                        <span class="cc-brand-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span class="fs-5 fw-bold">CampusConnect</span>
                    </a>
                    <h2 class="h4 fw-bold mb-3">Create a New Password</h2>
                    <p class="small text-white-50 mb-0" style="line-height: 1.65;">
                        Choose a strong password of at least 8 characters to secure your CampusConnect account.
                    </p>
                </div>
                <div class="small text-white-50 mt-4 pt-3 border-top border-white border-opacity-25">
                    <i class="fa-solid fa-shield-halved me-1"></i> Protected by encrypted password hashing.
                </div>
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <h1 class="h4 fw-bold mb-1">Reset Password</h1>
                <p class="text-muted small mb-4">Enter your email and your new password below.</p>

                @include('partials.alerts')

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat new password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                        <i class="fa-solid fa-key me-2"></i>Reset Password
                    </button>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Back to Sign In</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
