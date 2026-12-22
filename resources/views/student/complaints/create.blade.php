@extends('layouts.student')

@section('title', 'Submit New Complaint')
@section('page-title', 'Submit New Complaint')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="cc-card">
            <div class="cc-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>New Complaint Form</h2>
                    <div class="small text-muted">The department will be automatically assigned based on the selected category.</div>
                </div>
            </div>
            <div class="cc-card-body">
                <form method="POST" action="{{ route('student.complaints.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label small fw-semibold">Complaint Title <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Brief summary of the issue (e.g. Wi-Fi disconnecting in Lab 3)" required>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label small fw-semibold">Complaint Category <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Select a complaint category --</option>
                            @foreach ($departments as $department)
                                <optgroup label="{{ $department->department_name }}">
                                    @foreach ($department->categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            data-department="{{ $department->department_name }}"
                                            data-icon="{{ $department->icon ?? 'fa-building' }}"
                                            @selected(old('category_id') == $category->id)
                                        >
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="form-text">Selecting a category automatically routes your complaint to the responsible department.</div>
                    </div>

                    {{-- Read-only Auto-Assignment Preview --}}
                    <div id="autoRoutePreview" class="cc-route-box mb-3 d-none">
                        <div class="cc-stat-icon bg-primary text-white" style="width: 40px; height: 40px; font-size: 1rem;">
                            <i id="autoRouteIcon" class="fa-solid fa-building"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-semibold text-primary" style="font-size: 0.7rem; letter-spacing: 0.05em;">Automatically Routed To</div>
                            <div id="autoRouteDepartment" class="fw-bold text-dark"></div>
                        </div>
                        <span class="ms-auto badge bg-white text-primary border"><i class="fa-solid fa-lock me-1"></i>Auto-Assigned</span>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Detailed Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Include location, date/time, and specific details so the department can resolve this quickly..." required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="attachment" class="form-label small fw-semibold">Supporting Image or Document <span class="text-muted fw-normal">(Optional)</span></label>
                        <input type="file" id="attachment" name="attachment" class="form-control @error('attachment') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
                        <div class="form-text">Accepted formats: JPG, PNG, WEBP, PDF, DOC, DOCX (max 5 MB).</div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-paper-plane me-2"></i>Submit Complaint
                        </button>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cc-card">
            <div class="cc-card-header">
                <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-circle-info text-primary me-2"></i>Routing Guide</h3>
            </div>
            <div class="cc-card-body">
                @foreach ($departments as $department)
                    <div class="d-flex gap-3 {{ $loop->last ? '' : 'mb-3 pb-3 border-bottom' }}">
                        <div class="cc-stat-icon bg-primary bg-opacity-10 text-primary" style="width: 38px; height: 38px; font-size: 0.95rem;">
                            <i class="fa-solid {{ $department->icon ?? 'fa-building' }}"></i>
                        </div>
                        <div>
                            <div class="fw-semibold small">{{ $department->department_name }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ $department->categories->count() }} complaint categories</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('category_id');
    const preview = document.getElementById('autoRoutePreview');
    const deptLabel = document.getElementById('autoRouteDepartment');
    const deptIcon = document.getElementById('autoRouteIcon');

    const updateRoutePreview = () => {
        const option = select.options[select.selectedIndex];
        const deptName = option ? option.getAttribute('data-department') : '';
        const icon = option ? option.getAttribute('data-icon') : 'fa-building';

        if (deptName) {
            deptLabel.textContent = deptName;
            deptIcon.className = `fa-solid ${icon}`;
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    };

    select.addEventListener('change', updateRoutePreview);
    updateRoutePreview();
});
</script>
@endpush
