<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Decide-Us Studio</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w-collapsed: 72px;
            --sidebar-w-expanded: 260px;
            --sidebar-bg:    #0f0f1a;
            --sidebar-hover: #1e1e35;
            --accent:        #7c3aed;
            --accent-light:  #a78bfa;
            --header-h:      60px;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: #f1f3f9; margin: 0; overflow-x: hidden; }

        /* Overlay for mobile */
        #sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        #sidebar-overlay.active {
            opacity: 1; visibility: visible;
        }

        /* Sidebar Base */
        #sidebar {
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            transition: width .3s cubic-bezier(0.4, 0, 0.2, 1), left .3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1040;
            overflow: hidden;
            white-space: nowrap;
        }

        .sidebar-brand {
            padding: 16px 20px;
            border-bottom: 1px solid #2a2a45;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            height: var(--header-h); /* match header height */
        }
        .sidebar-brand img { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; }
        .sidebar-brand .brand-text { display: flex; flex-direction: column; justify-content: center; transition: opacity 0.2s; }
        .sidebar-brand span { color: #fff; font-weight: 700; font-size: 1rem; line-height: 1.2; }
        .sidebar-brand .sub { color: var(--accent-light); font-size: .7rem; }

        .sidebar-nav { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 10px 0; }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: #3a3a60; border-radius: 4px; }

        .nav-section-title {
            color: #5a5a80;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 16px 20px 6px;
            transition: opacity 0.2s;
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 20px;
            color: #9898b8;
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .2s;
            position: relative;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: #fff;
            background: var(--sidebar-hover);
            border-left-color: var(--accent);
        }
        .sidebar-link i { width: 32px; text-align: center; font-size: 1.1rem; flex-shrink: 0; }
        
        .sidebar-badge {
            margin-left: auto;
            background: var(--accent);
            color: #fff;
            font-size: .65rem;
            padding: 2px 7px;
            border-radius: 20px;
            transition: opacity 0.2s;
        }

        /* Desktop Hover Logic */
        @media (min-width: 769px) {
            #sidebar { width: var(--sidebar-w-collapsed); }
            #sidebar:hover { width: var(--sidebar-w-expanded); box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
            
            #sidebar .brand-text, 
            #sidebar .nav-section-title,
            #sidebar .sidebar-badge { opacity: 0; visibility: hidden; }
            
            #sidebar:hover .brand-text,
            #sidebar:hover .nav-section-title,
            #sidebar:hover .sidebar-badge { opacity: 1; visibility: visible; transition-delay: 0.1s; }

            #topbar { left: var(--sidebar-w-collapsed); }
            #main-content { margin-left: var(--sidebar-w-collapsed); }
            .mobile-toggle-btn { display: none; }
        }

        /* Mobile Slide-in Drawer Logic */
        @media (max-width: 768px) {
            #sidebar {
                left: -280px; 
                width: 260px; 
                box-shadow: 4px 0 15px rgba(0,0,0,0.2);
            }
            #sidebar.mobile-open { left: 0; }
            
            #topbar { left: 0; padding: 0 16px; gap: 12px; }
            #main-content { margin-left: 0; }
            
            .mobile-toggle-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                background: none;
                border: none;
                font-size: 1.3rem;
                color: #1a1a35;
                cursor: pointer;
                padding: 0;
                width: 44px;
                height: 44px; /* Touch friendly */
            }
        }

        /* Top Bar */
        #topbar {
            position: fixed;
            top: 0; right: 0;
            height: var(--header-h);
            background: #fff;
            border-bottom: 1px solid #e2e6ef;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            z-index: 1030;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
            transition: left .3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .topbar-title { font-size: 1rem; font-weight: 600; color: #1a1a35; flex: 1; }
        .topbar-admin { font-size: .85rem; color: #555; }
        @media (max-width: 576px) { .topbar-admin { display: none; } }
        .topbar-admin strong { color: var(--accent); }

        /* Main content */
        #main-content {
            padding-top: var(--header-h);
            min-height: 100vh;
            transition: margin-left .3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .content-wrapper { padding: 28px; }
        @media (max-width: 768px) { .content-wrapper { padding: 16px; } }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .stat-number { font-size: 1.8rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { font-size: .8rem; color: #888; margin-top: 2px; }

        /* Tables */
        .admin-table th { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: #888; border-top: none; }
        .admin-table tbody tr:hover { background: #f8f5ff; }

        /* Alert */
        .alert { border-radius: 10px; border: none; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Mobile Overlay -->
<div id="sidebar-overlay"></div>

<!-- Sidebar -->
<div id="sidebar">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" onerror="this.style.display='none'">
        <div class="brand-text">
            <span>Decide-Us</span>
            <span class="sub">Admin Panel</span>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="nav-section-title">CRM</div>
        <a href="{{ route('admin.inquiries.index') }}" class="sidebar-link {{ request()->routeIs('admin.inquiries*') ? 'active' : '' }}">
            <i class="fas fa-envelope-open-text"></i> Inquiries
        </a>
        <a href="{{ route('admin.quotations.index') }}" class="sidebar-link {{ request()->routeIs('admin.quotations*') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i> Quotations
        </a>
        <a href="{{ route('admin.clients.index') }}" class="sidebar-link {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Clients
        </a>

        <div class="nav-section-title">Content</div>
        <a href="{{ route('admin.projects.index') }}" class="sidebar-link {{ request()->routeIs('admin.projects*') ? 'active' : '' }}">
            <i class="fas fa-camera-retro"></i> Projects
        </a>
        <a href="{{ route('admin.portfolio.index') }}" class="sidebar-link {{ request()->routeIs('admin.portfolio*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Portfolio
        </a>
        <a href="{{ route('admin.theme.index') }}" class="sidebar-link {{ request()->routeIs('admin.theme*') ? 'active' : '' }}">
            <i class="fas fa-paint-roller"></i> Theme Settings
        </a>

        <div class="nav-section-title">Account</div>
        <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start cursor-pointer">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </nav>
</div>

<!-- Top Bar -->
<div id="topbar">
    <button class="mobile-toggle-btn" id="mobileToggle" aria-label="Toggle Menu">
        <i class="fas fa-bars"></i>
    </button>
    <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
    <div class="topbar-admin">
        Welcome, <strong>{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</strong>
    </div>
    <div class="rounded-circle bg-purple text-white d-flex align-items-center justify-content-center"
         style="width:34px;height:34px;background:var(--accent);color:#fff;font-weight:700;font-size:.85rem;">
        {{ substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1) }}
    </div>
</div>

<!-- Main Content -->
<div id="main-content">
    <div class="content-wrapper">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Mobile Sidebar Toggle Logic
        const toggleBtn = document.getElementById('mobileToggle');
        const overlay = document.getElementById('sidebar-overlay');
        const sidebar = document.getElementById('sidebar');

        function toggleMenu() {
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
        }

        if (toggleBtn && overlay) {
            toggleBtn.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);
        }

        // 2. Global Responsive Tables Fix
        // Wraps all un-wrapped .admin-table elements seamlessly in a Bootstrap responsive wrapper
        document.querySelectorAll('.admin-table').forEach(table => {
            if (!table.parentElement.classList.contains('table-responsive')) {
                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive border-0';
                table.parentNode.insertBefore(wrapper, table);
                wrapper.appendChild(table);
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>
