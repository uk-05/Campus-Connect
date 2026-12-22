<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="cc-stat-card">
            <div>
                <div class="cc-stat-label">{{ $totalLabel ?? 'Total Complaints' }}</div>
                <div class="cc-stat-value">{{ $stats['total'] }}</div>
            </div>
            <div class="cc-stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="cc-stat-card">
            <div>
                <div class="cc-stat-label">Pending</div>
                <div class="cc-stat-value text-warning-emphasis">{{ $stats['pending'] }}</div>
            </div>
            <div class="cc-stat-icon bg-warning bg-opacity-10 text-warning-emphasis">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="cc-stat-card">
            <div>
                <div class="cc-stat-label">In Progress</div>
                <div class="cc-stat-value text-primary">{{ $stats['in_progress'] }}</div>
            </div>
            <div class="cc-stat-icon bg-info bg-opacity-10 text-info-emphasis">
                <i class="fa-solid fa-arrows-rotate"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="cc-stat-card">
            <div>
                <div class="cc-stat-label">Resolved</div>
                <div class="cc-stat-value text-success">{{ $stats['resolved'] }}</div>
            </div>
            <div class="cc-stat-icon bg-success bg-opacity-10 text-success">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="cc-stat-card">
            <div>
                <div class="cc-stat-label">Rejected</div>
                <div class="cc-stat-value text-danger">{{ $stats['rejected'] }}</div>
            </div>
            <div class="cc-stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
        </div>
    </div>
</div>
