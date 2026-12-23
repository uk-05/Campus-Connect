@extends('layouts.auth')

@section('title', 'Forgot Password')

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
                    <h2 class="h4 fw-bold mb-3">Reset Your Password</h2>
                    <p class="small text-white-50 mb-0" style="line-height: 1.65;">
                        Enter the email address associated with your CampusConnect account and we will send you a secure password reset link.
                    </p>
                </div>
                <div class="small text-white-50 mt-4 pt-3 border-top border-white border-opacity-25">
                    <i class="fa-solid fa-clock me-1"></i> Reset links expire after 60 minutes for your security.
                </div>
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <div class="d-md-none mb-4">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-dark text-decoration-none">
                        <span class="cc-brand-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span class="fs-5 fw-bold">CampusConnect</span>
                    </a>
                </div>

                <h1 class="h4 fw-bold mb-1">Forgot Password?</h1>
                <p class="text-muted small mb-4">Enter your email address to receive a password reset link.</p>

                @include('partials.alerts')

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@campusconnect.com" required autofocus>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                        <i class="fa-solid fa-paper-plane me-2"></i>Send Reset Link
                    </button>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    Remembered your password?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Back to Sign In</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
