@extends('layouts.admin')

@section('title', 'Department Analytics')
@section('page-title', 'Department Analytics')

@section('content')
<div class="mb-4">
    <h2 class="h5 fw-bold mb-1">{{ $admin->department?->department_name }} — Performance Analytics</h2>
    <p class="small text-muted mb-0">Live charts computed directly from MySQL complaint records for your department.</p>
</div>

@include('partials.stat-cards', ['stats' => $stats, 'totalLabel' => 'Assigned'])

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0">Status Distribution</h3>
            </div>
            <div class="cc-card-body" style="min-height: 300px;">
                <canvas id="analyticsStatusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="cc-card h-100">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0">Complaints Received Over Time</h3>
            </div>
            <div class="cc-card-body" style="min-height: 300px;">
                <canvas id="analyticsTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="cc-card">
    <div class="cc-card-header">
        <h3 class="h6 fw-bold mb-0">Category-Wise Total vs Resolved Complaints</h3>
    </div>
    <div class="cc-card-body" style="min-height: 320px;">
        <canvas id="analyticsCategoryChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('analyticsStatusChart'), {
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

    new Chart(document.getElementById('analyticsTrendChart'), {
        type: 'line',
        data: {
            labels: @json($trendChart['labels']),
            datasets: [{
                label: 'Complaints',
                data: @json($trendChart['data']),
                borderColor: '#1d4ed8',
                backgroundColor: 'rgba(29, 78, 216, 0.12)',
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('analyticsCategoryChart'), {
        type: 'bar',
        data: {
            labels: @json($categoryChart['labels']),
            datasets: [
                {
                    label: 'Total Received',
                    data: @json($categoryChart['totals']),
                    backgroundColor: '#3b82f6',
                    borderRadius: 6
                },
                {
                    label: 'Resolved',
                    data: @json($categoryChart['resolved']),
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
});
</script>
@endpush
