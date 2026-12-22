@extends('layouts.auth')

@section('title', 'Student Registration')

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
                    <h2 class="h4 fw-bold mb-3">Student Account Registration</h2>
                    <p class="small text-white-50 mb-4" style="line-height: 1.65;">
                        Register once to submit complaints, upload supporting documents, receive instant notifications, and track every campus issue transparently.
                    </p>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><i class="fa-solid fa-check-circle text-info me-2"></i>Automatic routing to the right department</li>
                        <li class="mb-2"><i class="fa-solid fa-check-circle text-info me-2"></i>Unique tracking ID for every complaint</li>
                        <li class="mb-2"><i class="fa-solid fa-check-circle text-info me-2"></i>Private access to your own submissions</li>
                    </ul>
                </div>
                <div class="small text-white-50 pt-3 border-top border-white border-opacity-25">
                    <i class="fa-solid fa-lock me-1"></i> Administrator accounts are managed internally by the university.
                </div>
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <h1 class="h4 fw-bold mb-1">Create Student Account</h1>
                <p class="text-muted small mb-4">Fill in your details below to get started.</p>

                @include('partials.alerts')

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Ayesha Khan" required autofocus>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label small fw-semibold">University Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="student@university.edu" required>
                        </div>

                        <div class="col-sm-6">
                            <label for="student_id" class="form-label small fw-semibold">Student ID <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}" class="form-control @error('student_id') is-invalid @enderror" placeholder="CS-2024-101">
                        </div>

                        <div class="col-sm-6">
                            <label for="phone" class="form-label small fw-semibold">Phone <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="+92 300 0000000">
                        </div>

                        <div class="col-sm-6">
                            <label for="password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters" required>
                        </div>

                        <div class="col-sm-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-4 mb-3">
                        <i class="fa-solid fa-user-plus me-2"></i>Register Student Account
                    </button>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Sign In</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
