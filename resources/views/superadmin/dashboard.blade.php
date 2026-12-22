@extends('layouts.superadmin')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'System Overview')

@section('content')
<div class="cc-card mb-4 border-0 text-white" style="background: linear-gradient(135deg, #0c1f3f 0%, #1d4ed8 100%);">
    <div class="cc-card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="text-white-50 small text-uppercase fw-semibold mb-1"><i class="fa-solid fa-shield-halved me-1"></i> Centralized Administration</div>
            <h2 class="h4 fw-bold mb-1">Welcome, {{ auth()->user()->name }}</h2>
            <p class="mb-0 text-white-50 small">
                Monitoring <strong class="text-white">{{ $departmentCount }}</strong> departments &middot;
                <strong class="text-white">{{ $studentCount }}</strong> registered students &middot;
                Resolution Rate: <strong class="text-white">{{ $stats['resolution_rate'] }}%</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('superadmin.complaints.index') }}" class="btn btn-light text-primary fw-semibold">
                <i class="fa-solid fa-list-check me-2"></i>All Complaints
            </a>
            <a href="{{ route('superadmin.analytics') }}" class="btn btn-outline-light">
                <i class="fa-solid fa-chart-pie me-2"></i>Full Analytics
            </a>
        </div>
    </div>
</div>

@include('partials.stat-cards', ['stats' => $stats, 'totalLabel' => 'Total Received'])

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0">Complaints Received by Department</h3>
            </div>
            <div class="cc-card-body" style="min-height: 290px;">
                <canvas id="saDeptComparisonChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0">Distribution by Status</h3>
            </div>
            <div class="cc-card-body" style="min-height: 290px;">
                <canvas id="saStatusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="cc-card mb-4">
    <div class="cc-card-header">
        <h3 class="h6 fw-bold mb-0">Department Performance Summary</h3>
        <a href="{{ route('superadmin.departments.index') }}" class="btn btn-sm btn-outline-primary">Manage View</a>
    </div>
    <div class="table-responsive">
        <table class="table cc-table">
            <thead>
                <tr>
                    <th>Department</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Pending</th>
                    <th class="text-center">In Progress</th>
                    <th class="text-center">Resolved</th>
                    <th class="text-center">Rejected</th>
                    <th style="width: 180px;">Resolution Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departmentComparison['departments'] as $dept)
                    @php
                        $rate = $dept->complaints_count > 0 ? round(($dept->resolved_count / $dept->complaints_count) * 100) : 0;
                    @endphp
                    <tr>
                        <td class="fw-semibold">
                            <i class="fa-solid {{ $dept->icon ?? 'fa-building' }} text-primary me-2"></i>
                            {{ $dept->department_name }}
                        </td>
                        <td class="text-center fw-bold">{{ $dept->complaints_count }}</td>
                        <td class="text-center text-warning-emphasis fw-semibold">{{ $dept->pending_count }}</td>
                        <td class="text-center text-primary fw-semibold">{{ $dept->in_progress_count }}</td>
                        <td class="text-center text-success fw-semibold">{{ $dept->resolved_count }}</td>
                        <td class="text-center text-danger fw-semibold">{{ $dept->rejected_count }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $rate }}%"></div>
                                </div>
                                <span class="small fw-semibold">{{ $rate }}%</span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="cc-card">
    <div class="cc-card-header">
        <h3 class="h6 fw-bold mb-0">Recent Complaints Across Campus</h3>
        <a href="{{ route('superadmin.complaints.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table cc-table">
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Student</th>
                    <th>Title &amp; Category</th>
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
                        <td class="small fw-semibold">{{ $complaint->student->name }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($complaint->title, 38) }}</div>
                            <div class="small text-muted">{{ $complaint->category->category_name }}</div>
                        </td>
                        <td class="small">{{ str_replace(' Administration', '', $complaint->department->department_name) }}</td>
                        <td>@include('partials.status-badge', ['status' => $complaint->status])</td>
                        <td class="small text-muted">{{ $complaint->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('superadmin.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary">Details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No complaints submitted yet.</td>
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
    new Chart(document.getElementById('saDeptComparisonChart'), {
        type: 'bar',
        data: {
            labels: @json($departmentComparison['labels']),
            datasets: [
                {
                    label: 'Total Complaints',
                    data: @json($departmentComparison['totals']),
                    backgroundColor: '#1d4ed8',
                    borderRadius: 6
                },
                {
                    label: 'Resolved',
                    data: @json($departmentComparison['resolved']),
                    backgroundColor: '#16a34a',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('saStatusChart'), {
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
            cutout: '62%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endpush
