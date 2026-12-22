@extends(auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : (auth()->user()->isDeptAdmin() ? 'layouts.admin' : 'layouts.student'))

@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-id-card text-primary me-2"></i>Account Information</h2>
                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $user->roleLabel() }}</span>
            </div>
            <div class="cc-card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>

                    @if ($user->isStudent())
                        <div class="mb-3">
                            <label for="student_id" class="form-label small fw-semibold">Student ID</label>
                            <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $user->student_id) }}" class="form-control">
                        </div>
                    @endif

                    @if ($user->department)
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Assigned Department</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->department->department_name }}" disabled>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="cc-card">
            <div class="cc-card-header">
                <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-key text-primary me-2"></i>Change Password</h2>
            </div>
            <div class="cc-card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">New Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fa-solid fa-shield-halved me-2"></i>Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
