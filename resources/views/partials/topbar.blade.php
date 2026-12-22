@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $latestNotifications = auth()->user()->notifications()->latest()->take(6)->get();
@endphp

<header class="cc-topbar">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button id="ccSidebarToggle" type="button" class="btn btn-light btn-sm d-lg-none border" aria-label="Toggle Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="min-w-0">
            <h1 class="h5 mb-0 fw-bold text-truncate">@yield('page-title', 'Dashboard')</h1>
            <div class="small text-muted text-truncate">{{ $portalLabel ?? 'CampusConnect' }}</div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        {{-- Notifications Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-light border position-relative rounded-circle p-0" style="width: 40px; height: 40px;" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="fa-regular fa-bell text-secondary"></i>
                @if ($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" style="width: 340px; max-width: 92vw; border-radius: 12px; overflow: hidden;">
                <div class="d-flex align-items-center justify-content-between px-3 py-2 bg-light border-bottom">
                    <span class="fw-semibold small">Notifications</span>
                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.readAll') }}">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none small">Mark all read</button>
                        </form>
                    @endif
                </div>
                <div style="max-height: 320px; overflow-y: auto;">
                    @forelse ($latestNotifications as $notification)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="dropdown-item px-3 py-2 border-bottom text-wrap {{ $notification->read_at ? '' : 'bg-primary bg-opacity-10' }}">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="fw-semibold small text-dark">{{ $notification->data['title'] ?? 'Update' }}</div>
                                    @unless ($notification->read_at)
                                        <span class="badge bg-primary rounded-pill" style="font-size: 0.6rem;">New</span>
                                    @endunless
                                </div>
                                <div class="small text-muted mt-1">{{ $notification->data['message'] ?? '' }}</div>
                                <div class="text-secondary mt-1" style="font-size: 0.72rem;">{{ $notification->created_at->diffForHumans() }}</div>
                            </button>
                        </form>
                    @empty
                        <div class="px-3 py-4 text-center text-muted small">
                            <i class="fa-regular fa-bell-slash d-block fs-4 mb-2 opacity-50"></i>
                            No notifications yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Profile Quick Link --}}
        <a href="{{ route('profile.edit') }}" class="btn btn-light border d-none d-sm-inline-flex align-items-center gap-2 rounded-pill px-3 py-1">
            <span class="cc-avatar" style="width: 28px; height: 28px; font-size: 0.75rem;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="small fw-medium">{{ auth()->user()->name }}</span>
        </a>
    </div>
</header>
