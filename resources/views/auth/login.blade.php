@extends('layouts.auth')

@section('title', 'Sign In')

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
                    <h2 class="h4 fw-bold mb-3">Smart Campus Complaint &amp; Feedback Portal</h2>
                    <p class="small text-white-50 mb-0" style="line-height: 1.65;">
                        Submit complaints, monitor resolution progress in real time, and collaborate directly with university departments through a secure role-based platform.
                    </p>
                </div>
                <div class="small text-white-50 mt-4 pt-3 border-top border-white border-opacity-25">
                    <i class="fa-solid fa-shield-halved me-1"></i> Protected by role-based access control and secure authentication.
                </div>
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <div class="d-md-none mb-4">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-dark text-decoration-none">
                        <span class="cc-brand-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span class="fs-5 fw-bold">CampusConnect</span>
                    </a>
                </div>

                <h1 class="h4 fw-bold mb-1">Welcome Back</h1>
                <p class="text-muted small mb-4">Sign in with your CampusConnect email and password.</p>

                @include('partials.alerts')

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@campusconnect.com" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
                    </button>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    New student?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Create a Student Account</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
