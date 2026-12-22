@extends('layouts.admin')

@section('title', 'Department Dashboard')
@section('page-title', 'Department Dashboard')

@section('content')
<div class="cc-card mb-4 border-0 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);">
    <div class="cc-card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="text-white-50 small text-uppercase fw-semibold mb-1">
                <i class="fa-solid {{ $admin->department?->icon ?? 'fa-building' }} me-1"></i>
                {{ $admin->department?->department_name }}
            </div>
            <h2 class="h4 fw-bold mb-1">Welcome, {{ $admin->name }}</h2>
            <p class="mb-0 text-white-50 small">Resolution Rate: <strong class="text-white">{{ $stats['resolution_rate'] }}%</strong> &middot; Showing only complaints routed to your department.</p>
        </div>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-light text-primary fw-semibold px-4">
            <i class="fa-solid fa-inbox me-2"></i>Manage Complaints
        </a>
    </div>
</div>

@include('partials.stat-cards', ['stats' => $stats, 'totalLabel' => 'Assigned'])

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0">Complaint Distribution by Status</h3>
            </div>
            <div class="cc-card-body d-flex align-items-center justify-content-center" style="min-height: 270px;">
                <canvas id="deptStatusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0">Complaints Over Time (Last 6 Months)</h3>
            </div>
            <div class="cc-card-body" style="min-height: 270px;">
                <canvas id="deptTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="cc-card">
    <div class="cc-card-header">
        <h3 class="h6 fw-bold mb-0">Recent Departmental Complaints</h3>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table cc-table">
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Student</th>
                    <th>Title &amp; Category</th>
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
                            <div class="fw-semibold small">{{ $complaint->student->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $complaint->student->student_id ?: $complaint->student->email }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($complaint->title, 42) }}</div>
                            <div class="small text-muted">{{ $complaint->category->category_name }}</div>
                        </td>
                        <td>@include('partials.status-badge', ['status' => $complaint->status])</td>
                        <td class="small text-muted">{{ $complaint->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.complaints.show', $complaint) }}" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-pen-to-square me-1"></i>Review
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="cc-empty-state">
                                <i class="fa-regular fa-inbox d-block"></i>
                                <div class="fw-semibold text-dark">No complaints assigned yet</div>
                                <p class="small mb-0">New complaints routed to {{ $admin->department?->department_name }} will appear here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('deptStatusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statusChart['labels']),
            datasets: [{
                data: @json($statusChart['data']),
                backgroundColor: ['#f59e0b', '#2563eb', '#16a34a', '#dc2626'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            plugins: { legend: { position: 'bottom' } }
        }
    });

    new Chart(document.getElementById('deptTrendChart'), {
        type: 'line',
        data: {
            labels: @json($trendChart['labels']),
            datasets: [{
                label: 'Complaints Received',
                data: @json($trendChart['data']),
                borderColor: '#1d4ed8',
                backgroundColor: 'rgba(29, 78, 216, 0.12)',
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#1d4ed8'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
});
</script>
@endpush
