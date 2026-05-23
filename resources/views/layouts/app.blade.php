<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SGL School Supplies') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark pos-navbar fixed-top">
    <div class="container-fluid px-3">
        <button class="btn btn-link text-white me-2 d-lg-none sidebar-toggler" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <div class="brand-icon">
                <i class="bi bi-bag-heart-fill"></i>
            </div>
            <span class="brand-text d-none d-sm-inline">SGL School Supplies <span class="text-accent">POS</span></span>
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <!-- Date/Time -->
            <div class="d-none d-md-flex flex-column align-items-end">
                <small class="text-white-50 lh-1" id="current-date"></small>
                <small class="fw-semibold lh-1" id="current-time"></small>
            </div>

            <!-- Notifications -->
            <div class="dropdown">
                <button class="btn btn-link text-white position-relative p-1" data-bs-toggle="dropdown">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem">
                        3
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width:300px">
                    <li><h6 class="dropdown-header fw-bold">Notifications</h6></li>
                    <li><a class="dropdown-item py-2" href="{{ route('inventory.index') }}">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                        <small>Ballpen stock is low (5 left)</small>
                    </a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('inventory.index') }}">
                        <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                        <small>Eraser is out of stock!</small>
                    </a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('reports.index') }}">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <small>Daily report is ready</small>
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center small" href="#">View all notifications</a></li>
                </ul>
            </div>

            <!-- User Menu -->
            <div class="dropdown">
                <button class="btn btn-link text-white d-flex align-items-center gap-2 p-1" data-bs-toggle="dropdown">
                    <div class="avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline small">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-semibold">{{ Auth::user()->name ?? 'Admin User' }}</div>
                            <small class="text-muted">{{ Auth::user()->email ?? 'admin@store.com' }}</small>
                        </div>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-inner">
            <ul class="sidebar-menu list-unstyled mb-0">
                <li>
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-section-label">Sales</li>

                <li>
                    <a href="{{ route('pos.index') }}" class="sidebar-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                        <i class="bi bi-cart3"></i>
                        <span>Point of Sale</span>
                        <span class="badge bg-accent ms-auto">POS</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pos.history') }}" class="sidebar-link {{ request()->routeIs('pos.history') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i>
                        <span>Payment History</span>
                    </a>
                </li>

                <li class="sidebar-section-label">Inventory</li>

                <li>
                    <a href="{{ route('inventory.index') }}" class="sidebar-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i>
                        <span>Categories</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                        <i class="bi bi-truck"></i>
                        <span>Suppliers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('stock-in.index') }}" class="sidebar-link {{ request()->routeIs('stock-in.*') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-down"></i>
                        <span>Stock In</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('stock-out.index') }}" class="sidebar-link {{ request()->routeIs('stock-out.*') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-up"></i>
                        <span>Stock Out</span>
                    </a>
                </li>

                <li class="sidebar-section-label">Analytics</li>

                <li>
                    <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.low_stock') }}" class="sidebar-link {{ request()->routeIs('reports.low_stock') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>Low Stock Products</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.daily_sales') }}" class="sidebar-link {{ request()->routeIs('reports.daily_sales') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        <span>Daily Sales</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.best_selling') }}" class="sidebar-link {{ request()->routeIs('reports.best_selling') ? 'active' : '' }}">
                        <i class="bi bi-trophy"></i>
                        <span>Best Selling Products</span>
                    </a>
                </li>

                <li class="sidebar-section-label">Administration</li>

                <li>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Users & Staff</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="bi bi-gear"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>

            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-2 p-3">
                    <div class="avatar-circle avatar-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="small fw-semibold text-truncate">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="text-muted" style="font-size:0.7rem">
                            @if(Auth::user() && Auth::user()->role === 'admin')
                                <span class="badge bg-primary-subtle text-primary" style="font-size:0.65rem">Admin</span>
                            @else
                                <span class="badge bg-success-subtle text-success" style="font-size:0.65rem">Cashier</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div id="content-wrapper">
        <!-- Breadcrumb / Page Header -->
        <div class="page-header px-4 py-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="page-title mb-0">@yield('page-title', 'Dashboard')</h5>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
                <div>
                    @yield('page-actions')
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="px-4 pb-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggler = document.getElementById('sidebarToggle');

    toggler?.addEventListener('click', () => {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });

    // Clock
    function updateClock() {
        const now = new Date();
        document.getElementById('current-time').textContent = now.toLocaleTimeString('en-PH', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
        document.getElementById('current-date').textContent = now.toLocaleDateString('en-PH', {weekday:'short',month:'short',day:'numeric',year:'numeric'});
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@stack('scripts')
</body>
</html>