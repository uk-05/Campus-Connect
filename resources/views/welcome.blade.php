<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusConnect — Smart Campus Complaint & Feedback Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/campusconnect.css') }}" rel="stylesheet">
</head>
<body class="bg-white">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.08);">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <span class="cc-brand-icon" style="width: 36px; height: 36px; font-size: 1rem;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </span>
                CampusConnect
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">Student Registration</a>
            </div>
        </div>
    </nav>

    <section class="cc-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-50 text-white rounded-pill px-3 py-2 mb-3">
                        <i class="fa-solid fa-bolt me-1"></i> Smart University Complaint Management
                    </span>
                    <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.03em;">
                        One Unified Platform for Campus Complaints &amp; Feedback
                    </h1>
                    <p class="lead text-white-50 mb-4" style="max-width: 600px;">
                        Submit complaints about cafeteria, library, IT labs, or academics. CampusConnect automatically routes every issue to the right department and keeps you updated until resolution.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold px-4 text-primary">
                            <i class="fa-solid fa-user-plus me-2"></i>Register as Student
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Portal Login
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-4">
                        <h6 class="text-white fw-semibold mb-3"><i class="fa-solid fa-route me-2"></i>How Automatic Routing Works</h6>
                        <div class="d-flex gap-3 mb-3">
                            <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">1</span>
                            <div>
                                <div class="fw-semibold small text-white">Student Submits Complaint</div>
                                <div class="small text-white-50">Select a category and attach optional proof.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3 mb-3">
                            <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">2</span>
                            <div>
                                <div class="fw-semibold small text-white">Instant Department Assignment</div>
                                <div class="small text-white-50">System routes it directly to the responsible admin.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="badge bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">3</span>
                            <div>
                                <div class="fw-semibold small text-white">Track &amp; Receive Resolution</div>
                                <div class="small text-white-50">Monitor real-time status, remarks, and timeline updates.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-3">
            <div class="text-center mb-5">
                <h2 class="h3 fw-bold mb-2">Integrated Campus Departments</h2>
                <p class="text-muted mb-0">Every complaint category maps directly to its dedicated administrative team.</p>
            </div>
            <div class="row g-4">
                @foreach ($departments as $dept)
                    <div class="col-md-6 col-lg-3">
                        <div class="cc-card h-100 p-4">
                            <div class="cc-stat-icon bg-primary bg-opacity-10 text-primary mb-3">
                                <i class="fa-solid {{ $dept->icon ?? 'fa-building' }}"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-2">{{ $dept->department_name }}</h3>
                            <p class="small text-muted mb-3">{{ $dept->description }}</p>
                            <span class="badge bg-light text-primary border">{{ $dept->categories_count }} Categories</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="py-4 bg-white border-top">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
            <div>&copy; {{ date('Y') }} CampusConnect — Smart Campus Complaint &amp; Feedback Management System.</div>
            <div>Built with Laravel &amp; MySQL</div>
        </div>
    </footer>
</body>
</html>
