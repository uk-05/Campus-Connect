{{-- Main Complaint Details Card --}}
<div class="cc-card mb-4">
    <div class="cc-card-header flex-wrap">
        <div>
            <span class="cc-tracking-code mb-2">{{ $complaint->tracking_id }}</span>
            <h2 class="h5 fw-bold mb-1">{{ $complaint->title }}</h2>
            <div class="small text-muted">
                Submitted on {{ $complaint->created_at->format('M d, Y \a\t h:i A') }}
                @if ($showStudent ?? false)
                    &middot; by <strong class="text-dark">{{ $complaint->student->name }}</strong>
                    ({{ $complaint->student->email }}@if($complaint->student->student_id) &middot; {{ $complaint->student->student_id }}@endif)
                @endif
            </div>
        </div>
        <div>
            @include('partials.status-badge', ['status' => $complaint->status])
        </div>
    </div>
    <div class="cc-card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border">
                    <div class="small text-muted text-uppercase fw-semibold mb-1">Assigned Department</div>
                    <div class="fw-semibold">
                        <i class="fa-solid {{ $complaint->department->icon ?? 'fa-building' }} text-primary me-2"></i>
                        {{ $complaint->department->department_name }}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border">
                    <div class="small text-muted text-uppercase fw-semibold mb-1">Complaint Category</div>
                    <div class="fw-semibold">{{ $complaint->category->category_name }}</div>
                </div>
            </div>
        </div>

        <h6 class="fw-bold text-uppercase small text-muted mb-2">Complaint Description</h6>
        <p class="mb-4" style="white-space: pre-line; line-height: 1.65;">{{ $complaint->description }}</p>

        @if ($complaint->status === 'Rejected' && $complaint->rejection_reason)
            <div class="alert alert-danger border-0 mb-4">
                <div class="fw-bold small text-uppercase mb-1"><i class="fa-solid fa-ban me-1"></i> Rejection Reason</div>
                <div>{{ $complaint->rejection_reason }}</div>
            </div>
        @endif

        @if ($complaint->attachment)
            <div class="p-3 rounded-3 border bg-light">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <i class="fa-solid {{ $complaint->isImageAttachment() ? 'fa-file-image text-primary' : 'fa-file-lines text-danger' }} fs-4"></i>
                        <div class="min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $complaint->attachment_original_name ?? 'Supporting Attachment' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Supporting Evidence File</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        @if ($complaint->isImageAttachment())
                            <a href="{{ route('complaints.attachment.preview', $complaint) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-eye me-1"></i> View
                            </a>
                        @endif
                        <a href="{{ route('complaints.attachment.download', $complaint) }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-download me-1"></i> Download
                        </a>
                    </div>
                </div>
                @if ($complaint->isImageAttachment())
                    <div class="mt-3">
                        <img src="{{ route('complaints.attachment.preview', $complaint) }}" alt="Attachment preview" class="img-fluid rounded-2 border" style="max-height: 300px;">
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

{{-- Administrator Responses History --}}
<div class="cc-card mb-4">
    <div class="cc-card-header">
        <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-comments text-primary me-2"></i>Administrator Responses & Remarks</h3>
        <span class="badge bg-light text-dark border">{{ $complaint->responses->count() }}</span>
    </div>
    <div class="cc-card-body">
        @forelse ($complaint->responses as $resp)
            <div class="p-3 rounded-3 border bg-light bg-opacity-50 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="fw-semibold small">
                        <i class="fa-solid fa-user-shield text-primary me-1"></i>
                        {{ $resp->admin->name }}
                        <span class="text-muted fw-normal">({{ $resp->admin->department?->department_name ?? 'Super Administrator' }})</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if ($resp->status_changed_to)
                            @include('partials.status-badge', ['status' => $resp->status_changed_to])
                        @endif
                        <span class="small text-muted">{{ $resp->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                </div>
                <div class="small" style="white-space: pre-line; line-height: 1.6;">{{ $resp->response }}</div>
            </div>
        @empty
            <div class="text-center text-muted py-3 small">
                <i class="fa-regular fa-comment-dots d-block fs-3 mb-2 opacity-50"></i>
                No administrator responses have been posted yet.
            </div>
        @endforelse
    </div>
</div>

{{-- Status History Timeline --}}
<div class="cc-card">
    <div class="cc-card-header">
        <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-timeline text-primary me-2"></i>Status Activity Timeline</h3>
    </div>
    <div class="cc-card-body">
        <div class="cc-timeline">
            @foreach ($complaint->statusHistories as $history)
                @php
                    $dotClass = match ($history->new_status) {
                        'Resolved' => 'resolved',
                        'Rejected' => 'rejected',
                        'Pending' => 'pending',
                        default => '',
                    };
                @endphp
                <div class="cc-timeline-item">
                    <span class="cc-timeline-dot {{ $dotClass }}"></span>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                        <div class="fw-semibold small">
                            @if ($history->old_status)
                                <span class="text-muted">{{ $history->old_status }}</span>
                                <i class="fa-solid fa-arrow-right mx-1 text-muted small"></i>
                            @endif
                            <span>{{ $history->new_status }}</span>
                        </div>
                        <span class="small text-muted">{{ $history->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    @if ($history->note)
                        <div class="small text-muted mb-1">{{ $history->note }}</div>
                    @endif
                    <div class="text-secondary" style="font-size: 0.75rem;">
                        Updated by {{ $history->changer?->name ?? 'System' }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
