<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin') — CampusConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/campusconnect.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="cc-wrapper">
    <div id="ccSidebarBackdrop" class="cc-sidebar-backdrop"></div>

    <aside id="ccSidebar" class="cc-sidebar cc-sidebar-superadmin">
        <a href="{{ route('superadmin.dashboard') }}" class="cc-brand">
            <span class="cc-brand-icon"><i class="fa-solid fa-shield-halved"></i></span>
            <span>
                <span class="cc-brand-title d-block">CampusConnect</span>
                <span class="cc-brand-subtitle d-block">Super Admin</span>
            </span>
        </a>

        <nav class="cc-nav">
            <div class="cc-nav-label">Command Center</div>
            <a href="{{ route('superadmin.dashboard') }}" class="cc-nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Overview
            </a>
            <a href="{{ route('superadmin.complaints.index') }}" class="cc-nav-link {{ request()->routeIs('superadmin.complaints.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i> All Complaints
            </a>
            <a href="{{ route('superadmin.departments.index') }}" class="cc-nav-link {{ request()->routeIs('superadmin.departments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-columns"></i> Departments
            </a>
            <a href="{{ route('superadmin.analytics') }}" class="cc-nav-link {{ request()->routeIs('superadmin.analytics') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> System Analytics
            </a>

            <div class="cc-nav-label mt-2">Account</div>
            <a href="{{ route('profile.edit') }}" class="cc-nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i> Profile Settings
            </a>
        </nav>

        <div class="cc-sidebar-footer">
            <div class="cc-user-chip mb-2">
                <span class="cc-avatar bg-warning text-dark">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <div class="text-white fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
                    <div class="text-secondary" style="font-size: 0.72rem;">Central Administration</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100 opacity-75">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="cc-main">
        @include('partials.topbar', ['portalLabel' => 'Central Administration'])

        <main class="cc-content">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/campusconnect.js') }}"></script>
@stack('scripts')
</body>
</html>
