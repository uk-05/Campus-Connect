@extends('layouts.superadmin')

@section('title', 'Departments')
@section('page-title', 'Campus Departments')

@section('content')
<div class="row g-4">
    @foreach ($departments as $department)
        @php
            $rate = $department->complaints_count > 0 ? round(($department->resolved_count / $department->complaints_count) * 100) : 0;
        @endphp
        <div class="col-lg-6">
            <div class="cc-card h-100">
                <div class="cc-card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="cc-stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid {{ $department->icon ?? 'fa-building' }}"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0">{{ $department->department_name }}</h2>
                            <div class="small text-muted">
                                Admin: {{ $department->admins->pluck('email')->join(', ') ?: 'Unassigned' }}
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('superadmin.complaints.index', ['department_id' => $department->id]) }}" class="btn btn-sm btn-outline-primary">
                        View Complaints
                    </a>
                </div>
                <div class="cc-card-body">
                    <p class="small text-muted mb-3">{{ $department->description }}</p>

                    <div class="row g-2 text-center mb-3">
                        <div class="col-3">
                            <div class="p-2 rounded bg-light border">
                                <div class="fw-bold">{{ $department->complaints_count }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Total</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded bg-warning bg-opacity-10 border border-warning border-opacity-25">
                                <div class="fw-bold text-warning-emphasis">{{ $department->pending_count }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Pending</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded bg-primary bg-opacity-10 border border-primary border-opacity-25">
                                <div class="fw-bold text-primary">{{ $department->in_progress_count }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">In Progress</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded bg-success bg-opacity-10 border border-success border-opacity-25">
                                <div class="fw-bold text-success">{{ $department->resolved_count }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Resolved</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Resolution Rate</span>
                            <span class="fw-semibold">{{ $rate }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $rate }}%"></div>
                        </div>
                    </div>

                    <div class="small fw-semibold text-muted text-uppercase mb-2" style="font-size: 0.7rem;">Auto-Routed Categories</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach ($department->categories as $cat)
                            <span class="badge bg-light text-dark border fw-normal">{{ $cat->category_name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
