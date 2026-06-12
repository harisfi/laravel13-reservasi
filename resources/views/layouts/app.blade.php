<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            height: 56px;
            display: flex;
            align-items: center;
            padding: 0 1rem;
            font-size: 1rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .sidebar .nav-link {
            border-radius: 5px;
            margin: 2px 8px;
            padding: 8px 12px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link i { font-size: 1.1rem; }

        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-heading {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 1.25rem 0.25rem;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        .top-bar {
            height: 56px;
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .content-area {
            padding: 1.5rem;
        }

        .card-img-top { height: 200px; object-fit: cover; }
        .badge-vip { background-color: #ffd700; color: #333; }
        .badge-standard { background-color: #6c757d; }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    @auth
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="sidebar bg-dark" id="sidebar">
        <div class="sidebar-brand text-white">
            <i class="bi bi-calendar2-check me-2"></i>
            <span>Meeting Rooms</span>
        </div>
        <hr class="my-0 border-secondary">

        <nav class="py-2">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading text-secondary">Management</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('meeting-rooms*') ? 'active' : '' }}" href="{{ route('meeting-rooms.index') }}">
                        <i class="bi bi-door-open"></i> Meeting Rooms
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('customers*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                        <i class="bi bi-people"></i> Customers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('reservations*') ? 'active' : '' }}" href="{{ route('reservations.index') }}">
                        <i class="bi bi-calendar-event"></i> Reservations
                    </a>
                </li>
            </ul>

            <div class="sidebar-heading text-secondary">Administration</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-person-gear"></i> Users
                    </a>
                </li>
            </ul>
        </nav>

        <hr class="border-secondary mt-auto">
        <div class="px-3 pb-3">
            <div class="d-flex align-items-center text-white-50 small mb-2">
                <i class="bi bi-person-circle me-2 fs-5"></i>
                <div>
                    <div class="text-white fw-medium">{{ auth()->user()->name }}</div>
                    <div>{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="text-muted d-none d-lg-inline"></span>
            <span class="text-muted small">{{ now()->format('l, d M Y') }}</span>
        </div>
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>
    @endauth

    @guest
    <div class="container">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
    @endguest

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');
        if (toggle) {
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
        }
        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    </script>
</body>
</html>
