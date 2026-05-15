<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - ShopHub')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --secondary-color: #94a3b8;
            --dark-color: #f1f5f9;
            --light-bg: #0f0f1a;
            --border-color: #2a2a45;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #22d3ee;
        }
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background-color: var(--light-bg);
            font-size: 14px;
            color: #e0e0ec;
        }
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0a0a14 0%, #06060e 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .sidebar-brand {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand h4 {
            color: #fff;
            font-weight: 600;
            font-size: 20px;
            margin: 0;
        }
        .sidebar-brand span {
            color: var(--primary-color);
        }
        .sidebar-menu {
            padding: 16px 12px;
        }
        .nav-item-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        .nav-item-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .nav-item-link.active {
            background: var(--primary-color);
            color: #fff;
        }
        .nav-item-link i {
            margin-right: 12px;
            font-size: 18px;
            width: 24px;
            text-align: center;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        .topbar {
            background: #16162a;
            padding: 16px 32px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-color);
            margin: 0;
        }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-user .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .topbar-user .user-info {
            text-align: right;
        }
        .topbar-user .user-name {
            font-weight: 600;
            color: var(--dark-color);
        }
        .topbar-user .user-role {
            font-size: 12px;
            color: var(--secondary-color);
        }
        .content-area {
            padding: 32px;
        }
        .card {
            border: none;
            border-radius: 12px;
            background: #1a1a2e;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 20px;
            font-weight: 600;
            color: #e0e0ec;
        }
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        .btn-outline-primary {
            color: #818cf8;
            border-color: #4f46e5;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
        }
        .stat-card {
            border-radius: 12px;
            padding: 20px;
        }
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
        }
        .stat-card .stat-label {
            font-size: 13px;
            color: var(--secondary-color);
            margin-top: 4px;
        }
        .table {
            margin-bottom: 0;
            color: #e0e0ec;
        }
        .table thead th {
            background: #121222;
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: #c0c0d0;
            padding: 14px 16px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }
        .table tbody tr:hover {
            background: #222238;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 12px;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            background: #12121e;
            color: #e0e0ec;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            background: #1a1a2e;
            color: #fff;
        }
        .form-control::placeholder {
            color: #6a6a80;
        }
        .form-check-input {
            background-color: #2a2a45;
            border-color: #3a3a55;
        }
        .input-group-text {
            background: #1e1e32;
            border-color: var(--border-color);
            color: #a0a0b8;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .alert-success {
            background: #1a2e1e;
            color: #a0e0b0;
        }
        .alert-danger {
            background: #2e1a1a;
            color: #f0a0a0;
        }
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
        }
        .page-subtitle {
            color: var(--secondary-color);
            margin-bottom: 24px;
        }
        .text-muted {
            color: #9898b0 !important;
        }
        hr {
            border-color: var(--border-color);
        }
        .btn-close {
            filter: invert(1);
        }
        .btn-outline-secondary {
            color: #a0a0b8;
            border-color: #3a3a55;
        }
        .btn-outline-secondary:hover {
            background: #252540;
            border-color: #3a3a55;
            color: #fff;
        }
        .btn-outline-danger {
            color: #f87171;
            border-color: #b91c1c;
        }
        .btn-outline-danger:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            color: #fff;
        }
        .btn-outline-success {
            color: #34d399;
            border-color: #059669;
        }
        .btn-outline-success:hover {
            background: #059669;
            border-color: #059669;
            color: #fff;
        }
        .btn-outline-warning {
            color: #fbbf24;
            border-color: #d97706;
        }
        .btn-outline-warning:hover {
            background: #d97706;
            border-color: #d97706;
            color: #fff;
        }
        code {
            color: #f0a0f0;
        }
        .nav-tabs .nav-link {
            color: #a0a0b8;
        }
        .nav-tabs .nav-link.active {
            color: #fff;
            background: #1a1a2e;
            border-color: var(--border-color);
        }
        .dropdown-menu {
            background: #1a1a2e;
            border-color: var(--border-color);
        }
        .dropdown-item {
            color: #ccc;
        }
        .dropdown-item:hover {
            background: #252540;
            color: #fff;
        }
        .modal-content {
            background: #1a1a2e;
            border-color: var(--border-color);
        }
        .modal-header {
            border-color: var(--border-color);
        }
        .modal-footer {
            border-color: var(--border-color);
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-bag-check"></i> Shop<span>Hub</span></h4>
        </div>
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-item-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Products
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-item-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i> Categories
            </a>
            <a href="{{ route('admin.orders.index') }}" class="nav-item-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff"></i> Orders
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="nav-item-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated"></i> Coupons
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="nav-item-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <i class="bi bi-star-half"></i> Reviews
            </a>
            <a href="{{ route('admin.logs.index') }}" class="nav-item-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Activity Logs
            </a>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.1);">
            <a href="{{ route('home') }}" class="nav-item-link">
                <i class="bi bi-shop"></i> View Store
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="nav-item-link border-0 bg-transparent w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h1 class="topbar-title">@yield('page_title', 'Dashboard')</h1>
            <div class="topbar-user">
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    @else
    @yield('content')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>