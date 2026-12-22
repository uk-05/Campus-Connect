@extends('layouts.student')

@section('title', 'Complaint ' . $complaint->tracking_id)
@section('page-title', 'Complaint Details')

@section('content')
<div class="mb-3">
    <a href="{{ route('student.complaints.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to My Complaints
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @include('partials.complaint-detail-body', ['complaint' => $complaint, 'showStudent' => false])
    </div>
    <div class="col-lg-4">
        <div class="cc-card">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-route text-primary me-2"></i>Progress Overview</h3>
            </div>
            <div class="cc-card-body">
                @php
                    $step = match ($complaint->status) {
                        'Pending' => 1,
                        'In Progress' => 2,
                        'Resolved', 'Rejected' => 3,
                        default => 1,
                    };
                @endphp
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle {{ $step >= 1 ? 'bg-success' : 'bg-secondary' }}" style="width: 28px; height: 28px; display:flex; align-items:center; justify-content:center;">1</span>
                        <div>
                            <div class="fw-semibold small">Submitted &amp; Routed</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $complaint->created_at->format('M d, Y') }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle {{ $step >= 2 ? 'bg-primary' : 'bg-light text-muted border' }}" style="width: 28px; height: 28px; display:flex; align-items:center; justify-content:center;">2</span>
                        <div>
                            <div class="fw-semibold small">Department Review</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $complaint->department->department_name }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle {{ $step >= 3 ? ($complaint->status === 'Rejected' ? 'bg-danger' : 'bg-success') : 'bg-light text-muted border' }}" style="width: 28px; height: 28px; display:flex; align-items:center; justify-content:center;">3</span>
                        <div>
                            <div class="fw-semibold small">{{ $complaint->status === 'Rejected' ? 'Rejected' : 'Resolved' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                @if ($complaint->resolved_at)
                                    {{ $complaint->resolved_at->format('M d, Y') }}
                                @elseif ($complaint->status === 'Rejected')
                                    {{ $complaint->updated_at->format('M d, Y') }}
                                @else
                                    Awaiting final resolution
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
