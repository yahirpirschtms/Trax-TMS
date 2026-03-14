@extends('layouts.app')

@section('styles')
<style>
    .app-layout {
        display: flex;
        min-height: 100vh;
    }

    /* ── Sidebar ───────────────────────────────────────────────────────────── */
    .sidebar {
        width: 260px;
        background: linear-gradient(180deg, var(--bg-dark) 0%, #0F2140 100%);
        color: var(--text-light);
        display: flex;
        flex-direction: column;
        transition: width 0.3s ease, transform 0.3s ease;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        z-index: 100;
    }

    .sidebar.collapsed { width: 70px; }

    .sidebar-header {
        padding: 1.25rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .sidebar-header .logo-img      { height: 28px; width: auto; flex-shrink: 0; }
    .sidebar-header .logo-img.icon { display: none; height: 24px; }

    .sidebar-header .brand-text {
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 1px;
        white-space: nowrap;
        overflow: hidden;
        color: rgba(255,255,255,0.6);
    }

    .sidebar.collapsed .brand-text,
    .sidebar.collapsed .sidebar-header .logo-img.full { display: none; }
    .sidebar.collapsed .sidebar-header .logo-img.icon { display: block; }

    .sidebar-nav {
        flex: 1;
        padding: 0.75rem 0.5rem;
        overflow-y: auto;
    }

    .nav-section-title {
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(255,255,255,0.35);
        padding: 0.75rem 0.75rem 0.4rem;
    }

    .sidebar.collapsed .nav-section-title { display: none; }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0.75rem;
        border-radius: 8px;
        color: rgba(255,255,255,0.65);
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        transition: all 0.2s;
        margin-bottom: 2px;
        cursor: pointer;
    }

    .nav-item:hover  { background: rgba(255,255,255,0.08); color: #fff; }

    .nav-item.active {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
        color: #fff;
        box-shadow: 0 2px 8px rgba(21, 101, 192, 0.3);
    }

    .nav-item i    { width: 20px; text-align: center; font-size: 0.95rem; flex-shrink: 0; }
    .nav-item span { white-space: nowrap; overflow: hidden; }

    .sidebar.collapsed .nav-item span { display: none; }

    .sidebar-footer {
        padding: 0.75rem;
        border-top: 1px solid rgba(255,255,255,0.08);
    }

    /* ── Main content ──────────────────────────────────────────────────────── */
    .main-content {
        flex: 1;
        margin-left: 260px;
        transition: margin-left 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .sidebar.collapsed ~ .main-content { margin-left: 70px; }

    /* ── Topbar ────────────────────────────────────────────────────────────── */
    .topbar {
        background: #fff;
        padding: 0.75rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .topbar-left  { display: flex; align-items: center; gap: 1rem; }
    .topbar-right { display: flex; align-items: center; gap: 1rem; }

    .btn-toggle-sidebar {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.1rem;
        color: var(--text-secondary);
        padding: 6px;
        border-radius: 6px;
        transition: background 0.2s;
    }
    .btn-toggle-sidebar:hover { background: #F3F4F6; }

    .topbar-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.88rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-dark));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .btn-logout {
        background: none;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.45rem 0.9rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Inter', sans-serif;
    }
    .btn-logout:hover { border-color: var(--primary-red); color: var(--primary-red); background: var(--error-bg); }

    /* ── Page content ──────────────────────────────────────────────────────── */
    .page-content { flex: 1; padding: 1.5rem; }

    /* ── Sidebar overlay (mobile) ──────────────────────────────────────────── */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 90;
    }

    /* ── Responsive ────────────────────────────────────────────────────────── */
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); width: 260px; }
        .sidebar.mobile-open { transform: translateX(0); }
        .sidebar-overlay.active { display: block; }
        .main-content { margin-left: 0 !important; }
        .topbar { padding: 0.6rem 1rem; }
        .page-content { padding: 1rem; }
        .user-info span { display: none; }
    }
</style>
@yield('page-styles')
@endsection

@section('content')
<div class="app-layout">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/TMS logo stack vertical white-02.png') }}" alt="TMS" class="logo-img full">
            <img src="{{ asset('images/TMS logo stack vertical white-02.png') }}" alt="TMS" class="logo-img icon">
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-title">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-grid-2"></i>
                <span>Dashboard</span>
            </a>

            <div class="nav-section-title">Modules</div>
            <a href="{{ route('billing-block.index') }}" class="nav-item {{ request()->routeIs('billing-block.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Billing Block</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}" id="logoutFormSidebar">
                @csrf
                <a href="#" class="nav-item" onclick="event.preventDefault(); document.getElementById('logoutFormSidebar').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-toggle-sidebar" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->username, 0, 2)) }}
                    </div>
                    <span>{{ Auth::user()->username }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="page-content">
            @yield('page-content')
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
        } else {
            sidebar.classList.toggle('collapsed');
        }
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('mobile-open');
        document.getElementById('sidebarOverlay').classList.remove('active');
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            document.getElementById('sidebar').classList.remove('mobile-open');
            document.getElementById('sidebarOverlay').classList.remove('active');
        }
    });
</script>
@stack('page-scripts')
@endpush
