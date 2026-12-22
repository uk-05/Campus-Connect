@extends('layouts.student')

@section('title', 'My Complaints')
@section('page-title', 'My Complaints')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold mb-0">Complaint History</h2>
        <div class="small text-muted">Search, filter, and track every complaint you have submitted.</div>
    </div>
    <a href="{{ route('student.complaints.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle me-2"></i>Submit New Complaint
    </a>
</div>

<div class="cc-card mb-4">
    <div class="cc-card-body">
        <form method="GET" action="{{ route('student.complaints.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tracking ID, title, or keyword...">
            </div>
            <div class="col-md-3">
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
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sort</label>
                <select name="sort" class="form-select">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest First</option>
                    <option value="oldest" @selected(request('sort') === 'oldest')>Oldest First</option>
                    <option value="status" @selected(request('sort') === 'status')>By Status</option>
                </select>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100" title="Filter"><i class="fa-solid fa-filter"></i></button>
                <a href="{{ route('student.complaints.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="cc-card">
    <div class="table-responsive">
        <table class="table cc-table">
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Title &amp; Category</th>
                    <th>Assigned Department</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($complaints as $complaint)
                    <tr>
                        <td><span class="cc-tracking-code">{{ $complaint->tracking_id }}</span></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $complaint->title }}</div>
                            <div class="small text-muted">{{ $complaint->category->category_name }}</div>
                        </td>
                        <td class="small">{{ $complaint->department->department_name }}</td>
                        <td>@include('partials.status-badge', ['status' => $complaint->status])</td>
                        <td class="small text-muted">{{ $complaint->updated_at->format('M d, Y h:i A') }}</td>
                        <td class="text-end">
                            <a href="{{ route('student.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-eye me-1"></i>Track
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="cc-empty-state">
                                <i class="fa-solid fa-magnifying-glass d-block"></i>
                                <div class="fw-semibold text-dark mb-1">No complaints found</div>
                                <p class="small mb-0">Try adjusting your search or filter criteria, or submit a new complaint.</p>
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
