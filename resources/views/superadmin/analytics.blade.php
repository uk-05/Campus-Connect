@extends('layouts.superadmin')

@section('title', 'System Analytics')
@section('page-title', 'System Analytics & Reports')

@section('content')
<div class="mb-4">
    <h2 class="h5 fw-bold mb-1">Campus-Wide Complaint Analytics</h2>
    <p class="small text-muted mb-0">Interactive Chart.js visualizations generated directly from real MySQL database records.</p>
</div>

@include('partials.stat-cards', ['stats' => $stats, 'totalLabel' => 'Total Received'])

<div class="row g-4 mb-4">
    {{-- 1. Bar Chart: Comparison of complaints received by different departments --}}
    <div class="col-lg-7">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-chart-column text-primary me-2"></i>Complaints Received by Department</h3>
            </div>
            <div class="cc-card-body" style="min-height: 300px;">
                <canvas id="deptReceivedChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 2. Doughnut Chart: Complaint distribution by status --}}
    <div class="col-lg-5">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-chart-pie text-primary me-2"></i>Complaint Distribution by Status</h3>
            </div>
            <div class="cc-card-body" style="min-height: 300px;">
                <canvas id="statusDistributionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- 3. Line Chart: Complaints received over time --}}
    <div class="col-lg-7">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-chart-line text-primary me-2"></i>Complaints Received Over Time</h3>
            </div>
            <div class="cc-card-body" style="min-height: 300px;">
                <canvas id="complaintsOverTimeChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 4. Bar Chart: Department-wise resolved complaints --}}
    <div class="col-lg-5">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-circle-check text-success me-2"></i>Department-Wise Resolved Complaints</h3>
            </div>
            <div class="cc-card-body" style="min-height: 300px;">
                <canvas id="deptResolvedChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Comparison of complaints received by different departments
    new Chart(document.getElementById('deptReceivedChart'), {
        type: 'bar',
        data: {
            labels: @json($departmentComparison['labels']),
            datasets: [{
                label: 'Total Complaints Received',
                data: @json($departmentComparison['totals']),
                backgroundColor: ['#1d4ed8', '#0284c7', '#4f46e5', '#0f766e'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // 2. Distribution by status
    new Chart(document.getElementById('statusDistributionChart'), {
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

    // 3. Complaints received over time
    new Chart(document.getElementById('complaintsOverTimeChart'), {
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
                pointRadius: 5,
                pointBackgroundColor: '#1d4ed8'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // 4. Department-wise resolved complaints
    new Chart(document.getElementById('deptResolvedChart'), {
        type: 'bar',
        data: {
            labels: @json($departmentComparison['labels']),
            datasets: [{
                label: 'Resolved Complaints',
                data: @json($departmentComparison['resolved']),
                backgroundColor: '#16a34a',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
});
</script>
@endpush
