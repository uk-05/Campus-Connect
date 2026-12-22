@extends('layouts.admin')

@section('title', 'Manage Complaint ' . $complaint->tracking_id)
@section('page-title', 'Manage Complaint')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Department Complaints
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @include('partials.complaint-detail-body', ['complaint' => $complaint, 'showStudent' => true])
    </div>

    <div class="col-lg-4">
        {{-- Update Status Card --}}
        <div class="cc-card mb-4">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-sliders text-primary me-2"></i>Update Status</h3>
            </div>
            <div class="cc-card-body">
                <form method="POST" action="{{ route('admin.complaints.status', $complaint) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="statusSelect" class="form-label small fw-semibold">Complaint Status</label>
                        <select id="statusSelect" name="status" class="form-select" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $complaint->status) === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="rejectionReasonGroup" class="mb-3 {{ old('status', $complaint->status) === 'Rejected' ? '' : 'd-none' }}">
                        <label for="rejection_reason" class="form-label small fw-semibold text-danger">
                            Mandatory Rejection Reason <span class="text-danger">*</span>
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" class="form-control border-danger" placeholder="Explain clearly why this complaint is being rejected...">{{ old('rejection_reason', $complaint->rejection_reason) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="response" class="form-label small fw-semibold">Remark / Update Note <span class="text-muted fw-normal">(Optional)</span></label>
                        <textarea id="response" name="response" rows="3" class="form-control" placeholder="Add a remark visible to the student...">{{ old('response') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-check-circle me-2"></i>Save Status Update
                    </button>
                </form>
            </div>
        </div>

        {{-- Post Standalone Response Card --}}
        <div class="cc-card">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-reply text-primary me-2"></i>Add Response / Remark</h3>
            </div>
            <div class="cc-card-body">
                <form method="POST" action="{{ route('admin.complaints.responses', $complaint) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="quick_response" class="form-label small fw-semibold">Message to Student</label>
                        <textarea id="quick_response" name="response" rows="4" class="form-control" placeholder="Write an update or follow-up response..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fa-solid fa-paper-plane me-2"></i>Post Response
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
