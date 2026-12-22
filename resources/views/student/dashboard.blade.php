@extends('layouts.student')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')

@section('content')
<div class="cc-card mb-4 border-0 text-white" style="background: linear-gradient(135deg, #1d4ed8 0%, #0f172a 100%);">
    <div class="cc-card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1">Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="mb-0 text-white-50 small">
                Submit campus feedback, track active complaints, and review responses from university departments.
            </p>
        </div>
        <a href="{{ route('student.complaints.create') }}" class="btn btn-light text-primary fw-semibold px-4">
            <i class="fa-solid fa-plus-circle me-2"></i>Submit New Complaint
        </a>
    </div>
</div>

@include('partials.stat-cards', ['stats' => $stats, 'totalLabel' => 'Submitted'])

<div class="cc-card">
    <div class="cc-card-header">
        <div>
            <h3 class="h6 fw-bold mb-0">Recent Complaints</h3>
            <div class="small text-muted">Your latest submitted issues and current statuses</div>
        </div>
        <a href="{{ route('student.complaints.index') }}" class="btn btn-sm btn-outline-primary">
            View All <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table cc-table">
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Complaint Title</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentComplaints as $complaint)
                    <tr>
                        <td><span class="cc-tracking-code">{{ $complaint->tracking_id }}</span></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($complaint->title, 45) }}</div>
                            <div class="small text-muted">{{ $complaint->category->category_name }}</div>
                        </td>
                        <td>
                            <span class="small fw-medium">
                                <i class="fa-solid {{ $complaint->department->icon ?? 'fa-building' }} text-primary me-1"></i>
                                {{ str_replace(' Administration', '', $complaint->department->department_name) }}
                            </span>
                        </td>
                        <td>@include('partials.status-badge', ['status' => $complaint->status])</td>
                        <td class="small text-muted">{{ $complaint->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('student.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-eye me-1"></i>Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="cc-empty-state">
                                <i class="fa-regular fa-folder-open d-block"></i>
                                <div class="fw-semibold text-dark mb-1">No complaints submitted yet</div>
                                <p class="small mb-3">Have feedback or an issue on campus? Submit your first complaint and we will route it automatically.</p>
                                <a href="{{ route('student.complaints.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-plus-circle me-1"></i>Submit Complaint
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
