@extends('layouts.superadmin')

@section('title', 'All Complaints')
@section('page-title', 'All Campus Complaints')

@section('content')
<div class="cc-card mb-4">
    <div class="cc-card-body">
        <form method="GET" action="{{ route('superadmin.complaints.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ID, title, or student...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                            {{ str_replace(' Administration', '', $department->department_name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label small fw-semibold">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control px-2">
            </div>
            <div class="col-md-1">
                <label class="form-label small fw-semibold">To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control px-2">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100" title="Filter"><i class="fa-solid fa-filter"></i></button>
                <a href="{{ route('superadmin.complaints.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="cc-card">
    <div class="cc-card-header">
        <h2 class="h6 fw-bold mb-0">Complaint Records Across All Departments</h2>
        <span class="badge bg-light text-dark border">{{ $complaints->total() }} Results</span>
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
                @forelse ($complaints as $complaint)
                    <tr>
                        <td><span class="cc-tracking-code">{{ $complaint->tracking_id }}</span></td>
                        <td>
                            <div class="fw-semibold small">{{ $complaint->student->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $complaint->student->email }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($complaint->title, 40) }}</div>
                            <div class="small text-muted">{{ $complaint->category->category_name }}</div>
                        </td>
                        <td class="small fw-medium">{{ str_replace(' Administration', '', $complaint->department->department_name) }}</td>
                        <td>@include('partials.status-badge', ['status' => $complaint->status])</td>
                        <td class="small text-muted">{{ $complaint->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('superadmin.complaints.show', $complaint) }}" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="cc-empty-state">
                                <i class="fa-solid fa-magnifying-glass d-block"></i>
                                <div class="fw-semibold text-dark">No complaints match your filters</div>
                                <p class="small mb-0">Adjust your search, department, status, or date range.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($complaints->hasPages())
        <div class="cc-card-body border-top py-3">
            {{ $complaints->links() }}
        </div>
    @endif
</div>
@endsection
