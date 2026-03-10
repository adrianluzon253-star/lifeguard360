<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LifeGuard360') — LifeGuard360</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <style>
        /* ══════════════════════════════════════════════════════
           CSS VARIABLES — LIGHT & DARK
        ══════════════════════════════════════════════════════ */
        :root,
        [data-theme="light"] {
            --bg-body:           #f5f7fb;
            --bg-card:           #ffffff;
            --bg-header:         #ffffff;
            --bg-input:          #ffffff;
            --bg-hover:          #fafbff;
            --bg-muted:          #f0f2f7;
            --bg-muted2:         #f8f9fb;
            --text-primary:      #1a2035;
            --text-secondary:    #566274;
            --text-muted:        #9098b1;
            --text-faint:        #b0bec5;
            --border-color:      #f0f2f7;
            --border-input:      #e8eaf0;
            --shadow-card:       0 2px 12px rgba(0,0,0,0.07);
            --shadow-header:     0 1px 4px rgba(0,0,0,0.04);
            --accent:            #f93b1d;

            --sb-bg:             #1a2332;
            --sb-bg-hover:       rgba(255,255,255,0.07);
            --sb-bg-active:      rgba(249,59,29,0.18);
            --sb-border:         rgba(255,255,255,0.07);
            --sb-brand-name:     #ffffff;
            --sb-brand-sub:      rgba(255,255,255,0.38);
            --sb-user-name:      #ffffff;
            --sb-user-role:      rgba(255,255,255,0.38);
            --sb-nav-label:      rgba(255,255,255,0.28);
            --sb-link:           rgba(255,255,255,0.58);
            --sb-link-hover:     #ffffff;
            --sb-link-active:    #ffffff;
            --sb-icon-active:    #f93b1d;
            --sb-logout:         rgba(255,255,255,0.48);
            --sb-logout-hover-bg:rgba(249,59,29,0.15);
            --sb-logout-hover:   #f93b1d;
        }

        [data-theme="dark"] {
            --bg-body:           #0f1117;
            --bg-card:           #1a1f2e;
            --bg-header:         #151929;
            --bg-input:          #1e2435;
            --bg-hover:          #1e2435;
            --bg-muted:          #1e2435;
            --bg-muted2:         #1e2435;
            --text-primary:      #e8eaf0;
            --text-secondary:    #9098b1;
            --text-muted:        #6b7280;
            --text-faint:        #4b5563;
            --border-color:      #262d3f;
            --border-input:      #2d3550;
            --shadow-card:       0 2px 16px rgba(0,0,0,0.35);
            --shadow-header:     0 1px 6px rgba(0,0,0,0.25);
            --accent:            #f93b1d;

            --sb-bg:             #0a0d14;
            --sb-bg-hover:       rgba(255,255,255,0.05);
            --sb-bg-active:      rgba(249,59,29,0.2);
            --sb-border:         rgba(255,255,255,0.055);
            --sb-brand-name:     #e8eaf0;
            --sb-brand-sub:      rgba(232,234,240,0.35);
            --sb-user-name:      #e8eaf0;
            --sb-user-role:      rgba(232,234,240,0.35);
            --sb-nav-label:      rgba(232,234,240,0.25);
            --sb-link:           rgba(232,234,240,0.52);
            --sb-link-hover:     #e8eaf0;
            --sb-link-active:    #ffffff;
            --sb-icon-active:    #f93b1d;
            --sb-logout:         rgba(232,234,240,0.42);
            --sb-logout-hover-bg:rgba(249,59,29,0.15);
            --sb-logout-hover:   #f93b1d;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            margin: 0; padding: 0;
            min-height: 100vh;
            transition: background .3s, color .3s;
        }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 240px;
            height: 100vh;
            background: var(--sb-bg);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
            transition: background .3s;
            border-right: 1px solid var(--sb-border);
        }

        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid var(--sb-border);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: border-color .3s;
        }
        .sidebar-brand-icon {
            width: 38px; height: 38px;
            background: #f93b1d;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white; font-weight: 800;
            box-shadow: 0 4px 12px rgba(249,59,29,0.4);
            flex-shrink: 0;
        }
        .sidebar-brand-text { line-height: 1.2; }
        .sidebar-brand-name {
            font-size: 15px; font-weight: 800;
            color: var(--sb-brand-name);
            letter-spacing: 0.2px;
            transition: color .3s;
        }
        .sidebar-brand-sub {
            font-size: 10px;
            color: var(--sb-brand-sub);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color .3s;
        }

        .sidebar-user {
            padding: 16px 20px;
            border-bottom: 1px solid var(--sb-border);
            display: flex; align-items: center; gap: 10px;
            transition: border-color .3s;
        }
        .sidebar-user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #f93b1d, #ea1e63);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 14px; flex-shrink: 0;
        }
        .sidebar-user-name {
            font-size: 13px; font-weight: 600;
            color: var(--sb-user-name);
            transition: color .3s;
        }
        .sidebar-user-role {
            font-size: 11px;
            color: var(--sb-user-role);
            transition: color .3s;
        }

        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .sidebar-nav-label {
            font-size: 10px; font-weight: 700;
            color: var(--sb-nav-label);
            text-transform: uppercase; letter-spacing: 1px;
            padding: 4px 10px 8px;
            transition: color .3s;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 9px;
            text-decoration: none;
            color: var(--sb-link);
            font-size: 13px; font-weight: 500;
            transition: background .18s, color .18s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover {
            background: var(--sb-bg-hover);
            color: var(--sb-link-hover);
        }
        .sidebar-link.active {
            background: var(--sb-bg-active);
            color: var(--sb-link-active);
            font-weight: 600;
        }
        .sidebar-link.active i { color: var(--sb-icon-active); }
        .sidebar-link i { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-link .badge {
            margin-left: auto; font-size: 10px; font-weight: 700;
            padding: 2px 7px; border-radius: 10px;
        }

        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid var(--sb-border);
            transition: border-color .3s;
        }
        .sidebar-logout {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 9px;
            text-decoration: none;
            color: var(--sb-logout);
            font-size: 13px; font-weight: 500;
            transition: background .18s, color .18s;
            width: 100%;
            background: none; border: none; cursor: pointer;
        }
        .sidebar-logout:hover {
            background: var(--sb-logout-hover-bg);
            color: var(--sb-logout-hover);
        }

        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-header {
            background: var(--bg-header);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-header);
            transition: background .3s, border-color .3s;
        }
        .top-header-left h4 {
            font-size: 18px; font-weight: 800;
            color: var(--text-primary); margin: 0 0 2px;
        }
        .top-header-left p { font-size: 12px; color: var(--text-muted); margin: 0; }
        .top-header-right { display: flex; align-items: center; gap: 12px; }

        .theme-toggle {
            position: relative;
            width: 52px; height: 28px;
            cursor: pointer; flex-shrink: 0;
        }
        .theme-toggle input { opacity:0; width:0; height:0; position:absolute; }
        .theme-toggle-track {
            position: absolute; inset: 0;
            border-radius: 14px;
            background: #e0e4ef;
            transition: background .3s;
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 5px; font-size: 12px;
        }
        .theme-toggle input:checked + .theme-toggle-track { background: #2d3550; }
        .theme-toggle-thumb {
            position: absolute; top: 3px; left: 3px;
            width: 22px; height: 22px; border-radius: 50%;
            background: white;
            box-shadow: 0 1px 4px rgba(0,0,0,0.2);
            transition: transform .3s;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
        }
        .theme-toggle input:checked ~ .theme-toggle-thumb { transform: translateX(24px); }

        .page-content { padding: 28px; flex: 1; }

        .flash-success {
            background: #e8f5e9; border-left: 4px solid #27ae60;
            padding: 12px 18px; border-radius: 8px;
            font-size: 13px; color: #1b5e20; font-weight: 600;
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }
        .flash-error {
            background: #fde8e8; border-left: 4px solid #c62828;
            padding: 12px 18px; border-radius: 8px;
            font-size: 13px; color: #b71c1c; font-weight: 600;
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }
        [data-theme="dark"] .flash-success { background:#1a2e1c; color:#6ee07a; }
        [data-theme="dark"] .flash-error   { background:#2e1a1a; color:#f08080; }

        [data-theme="dark"] .dash-stat-card,
        [data-theme="dark"] .em-stat-card,
        [data-theme="dark"] .show-card,
        [data-theme="dark"] .form-card,
        [data-theme="dark"] .fc {
            background: var(--bg-card) !important;
            box-shadow: var(--shadow-card) !important;
        }
        [data-theme="dark"] .fc-head {
            background: var(--bg-muted2) !important;
            border-color: var(--border-color) !important;
        }
        [data-theme="dark"] .f-input {
            background: var(--bg-input) !important;
            color: var(--text-primary) !important;
            border-color: var(--border-input) !important;
        }
        [data-theme="dark"] .f-input::placeholder { color: var(--text-faint) !important; }
        [data-theme="dark"] .f-label  { color: var(--text-secondary) !important; }
        [data-theme="dark"] .f-hint   { color: var(--text-muted) !important; }
        [data-theme="dark"] .resp-card,
        [data-theme="dark"] .status-card {
            background: var(--bg-card) !important;
            border-color: var(--border-input) !important;
        }
        [data-theme="dark"] .resp-card:hover,
        [data-theme="dark"] .status-card:hover { background: var(--bg-hover) !important; }
        [data-theme="dark"] .resp-name,
        [data-theme="dark"] .s-title { color: var(--text-primary) !important; }
        [data-theme="dark"] .resp-meta,
        [data-theme="dark"] .s-desc,
        [data-theme="dark"] .drop-zone-sub { color: var(--text-muted) !important; }
        [data-theme="dark"] .drop-zone {
            background: var(--bg-muted2) !important;
            border-color: var(--border-input) !important;
        }
        [data-theme="dark"] .resp-avatar { background: var(--bg-muted) !important; }
        [data-theme="dark"] .btn-ghost-custom {
            background: var(--bg-muted) !important;
            color: var(--text-secondary) !important;
            border-color: var(--border-input) !important;
        }
        [data-theme="dark"] .btn-ghost-custom:hover {
            background: var(--bg-hover) !important;
            color: var(--text-primary) !important;
        }
        [data-theme="dark"] .dash-stat-label,
        [data-theme="dark"] .em-stat-label,
        [data-theme="dark"] .detail-label,
        [data-theme="dark"] .dash-chart-sub,
        [data-theme="dark"] .show-card-sub { color: var(--text-muted) !important; }
        [data-theme="dark"] .dash-chart-title,
        [data-theme="dark"] .show-card-title,
        [data-theme="dark"] .detail-value  { color: var(--text-primary) !important; }
        [data-theme="dark"] .em-th         { color: var(--text-muted) !important; }
        [data-theme="dark"] .em-row:hover  { background: var(--bg-hover) !important; }
        [data-theme="dark"] table thead tr { background: #1e2435 !important; }
        [data-theme="dark"] table tbody tr { border-color: var(--border-color) !important; }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select   {
            background: var(--bg-input) !important;
            color: var(--text-primary) !important;
            border-color: var(--border-input) !important;
        }
        [data-theme="dark"] .form-control::placeholder { color: var(--text-muted) !important; }
        [data-theme="dark"] .form-label    { color: var(--text-secondary) !important; }
        [data-theme="dark"] .pagination .page-link {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }
        [data-theme="dark"] .pagination .page-item.active .page-link {
            background: var(--accent); border-color: var(--accent); color: white;
        }
        [data-theme="dark"] code { background: #252d42 !important; color: #9098b1 !important; }

        @keyframes pulse-green {
            0%,100% { box-shadow: 0 0 0 3px rgba(34,197,94,0.25); }
            50%      { box-shadow: 0 0 0 7px rgba(34,197,94,0.06); }
        }
        @keyframes pulse-scale {
            0%,100% { transform: scale(1); }
            50%      { transform: scale(1.14); }
        }
        @keyframes shimmer {
            0%   { left: -100%; }
            100% { left: 200%; }
        }
        @keyframes pulse-dot {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.4; transform:scale(1.5); }
        }
    </style>

    @stack('styles')
</head>
<body>

<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">🛡</div>
        <div class="sidebar-brand-text">
            <div class="sidebar-brand-name">lifeguard360</div>
            <div class="sidebar-brand-sub">Command Center</div>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            {{ strtoupper(substr(auth()->check() ? auth()->user()->name : 'Admin', 0, 1)) }}
        </div>
        <div>
            <div class="sidebar-user-name">{{ auth()->check() ? auth()->user()->name : 'Admin' }}</div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-nav-label">Main Menu</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>

        <a href="{{ route('emergencies.index') }}"
           class="sidebar-link {{ request()->routeIs('emergencies.*') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Emergencies
            @php
                // Get active count from Firebase instead of database
                try {
                    $firebase = app(\App\Services\FirebaseService::class);
                    $allReports = $firebase->getAllEmergencyReports();
                    $activeCount = collect($allReports)->filter(function($r) {
                        $status = strtolower($r['Status'] ?? '');
                        return in_array($status, ['pending', 'active', 'in progress']);
                    })->count();
                } catch (\Exception $e) {
                    $activeCount = 0;
                }
            @endphp
            @if($activeCount > 0)
                <span class="badge bg-danger">{{ $activeCount }}</span>
            @endif
        </a>

        <a href="{{ route('responders.index') }}"
           class="sidebar-link {{ request()->routeIs('responders.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i>
            Responders
        </a>

        <a href="{{ route('reports') }}"
           class="sidebar-link {{ request()->routeIs('reports') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i>
            Reports
        </a>
    </nav>

    <div class="sidebar-footer">
        @if(Route::has('logout'))
        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Log out?')">
            @csrf
            <button type="submit" class="sidebar-logout">
                <i class="bi bi-box-arrow-left" style="font-size:16px;"></i>
                Logout
            </button>
        </form>
        @else
        <a href="{{ url('/') }}" class="sidebar-logout" style="text-decoration:none;">
            <i class="bi bi-box-arrow-left" style="font-size:16px;"></i>
            Logout
        </a>
        @endif
    </div>

</aside>

<div class="main-wrapper">

    <div class="top-header">
        <div class="top-header-left">
            <h4>@yield('page-title', 'Dashboard')</h4>
            <p>@yield('page-subtitle', '')</p>
        </div>
        <div class="top-header-right">
            @yield('page-actions')

            <label class="theme-toggle" title="Toggle dark/light mode">
                <input type="checkbox" id="theme-checkbox" onchange="toggleTheme(this.checked)">
                <div class="theme-toggle-track">
                    <span>☀️</span>
                    <span>🌙</span>
                </div>
                <div class="theme-toggle-thumb" id="theme-thumb">
                    <span id="theme-thumb-icon">☀️</span>
                </div>
            </label>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="flash-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flash-error">
                <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function () {
    const saved = localStorage.getItem('lg360-theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
    const cb    = document.getElementById('theme-checkbox');
    const thumb = document.getElementById('theme-thumb-icon');
    if (cb)    cb.checked        = (saved === 'dark');
    if (thumb) thumb.textContent = saved === 'dark' ? '🌙' : '☀️';
})();

function toggleTheme(isDark) {
    const theme = isDark ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('lg360-theme', theme);
    const thumb = document.getElementById('theme-thumb-icon');
    if (thumb) thumb.textContent = isDark ? '🌙' : '☀️';
    if (typeof rerenderChartsForTheme === 'function') rerenderChartsForTheme(isDark);
}
</script>

@stack('scripts')
</body>
</html>
