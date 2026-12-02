<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SinarPOS - Toko Sinar Baru')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #3182CE;
            --blue-dark: #245A91;
            --blue-light: #EBF4FF;
            --bg: #F7F9FC;
            --surface: #FFFFFF;
            --border: #E5EAF0;
            --text: #263445;
            --text-muted: #8492A6;
            --success: #269B70;
            --success-bg: #EAF7F1;
            --warning: #E5A13B;
            --warning-bg: #FEF6E7;
            --danger: #D9534F;
            --danger-bg: #FDF0EF;
            --radius: 8px;
            --shadow: 0 1px 2px rgba(38, 52, 69, 0.04);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-size: 13.5px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* App Shell */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 232px;
            flex-shrink: 0;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-brand {
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .brand-name { font-weight: 700; font-size: 15px; color: var(--text); line-height: 1.2; }
        .brand-sub { font-size: 11px; color: var(--text-muted); }

        .sidebar-nav {
            flex: 1;
            padding: 12px;
            overflow-y: auto;
        }
        .nav-group-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            padding: 10px 10px 4px;
        }
        .nav-group-label:first-child { padding-top: 2px; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            margin-bottom: 2px;
            border-radius: 7px;
            color: #4A5568;
            text-decoration: none;
            font-weight: 500;
            font-size: 13.5px;
            transition: background 0.12s ease, color 0.12s ease;
        }
        .nav-link:hover {
            background: var(--bg);
            color: var(--text);
        }
        .nav-link.active {
            background: var(--blue-light);
            color: var(--blue);
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 12px 14px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .user-chip { display: flex; align-items: center; gap: 9px; min-width: 0; }
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue-light);
            color: var(--blue);
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .user-meta { min-width: 0; }
        .user-name {
            font-weight: 600;
            font-size: 12.5px;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-role { font-size: 11px; color: var(--text-muted); }
        .btn-logout-side {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-muted);
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .btn-logout-side:hover {
            background: var(--danger-bg);
            color: var(--danger);
            border-color: #F6C8C6;
        }

        /* Main Workspace */
        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .topbar-left { display: flex; align-items: center; gap: 10px; }
        .mobile-menu-btn {
            display: none;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 6px 8px;
            cursor: pointer;
            color: var(--text);
        }
        .topbar-title { font-size: 15px; font-weight: 600; color: var(--text); margin: 0; }
        .topbar-date { font-size: 12.5px; color: var(--text-muted); }

        .content-area {
            padding: 20px 24px 32px;
            width: 100%;
            max-width: 1280px;
        }

        /* Surfaces & Cards */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }
        .page-header h2 { margin: 0; font-size: 17px; font-weight: 600; color: var(--text); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            background: var(--blue);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            border: 1px solid transparent;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            font-family: inherit;
            transition: background 0.12s ease;
        }
        .btn:hover { background: var(--blue-dark); }
        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border-color: var(--border);
        }
        .btn-secondary:hover { background: var(--bg); }
        .btn-warning { background: var(--warning); color: #fff; }
        .btn-warning:hover { background: #CA8A27; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #B93F3B; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #1E7E5B; }
        .btn-sm { height: 29px; padding: 0 10px; font-size: 12px; }
        form.inline { display: inline; }

        /* Forms */
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 5px; font-weight: 500; color: var(--text); font-size: 13px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea {
            width: 100%;
            min-height: 36px;
            padding: 7px 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: var(--surface);
            transition: border-color 0.12s ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--blue);
        }
        .error { color: var(--danger); font-size: 12px; margin-top: 4px; }
        .readonly {
            background: var(--bg);
            padding: 8px 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
        }
        .filter-bar {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        /* Tables */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 8px;
        }
        th, td {
            border-bottom: 1px solid var(--border);
            padding: 10px 12px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background: var(--bg);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-top: 1px solid var(--border);
        }
        tbody tr:hover { background: #FAFCFF; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }

        /* Alerts & Badges */
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; border: 1px solid transparent; font-size: 13px; }
        .alert-success { background: var(--success-bg); color: #1B7252; border-color: #B7E4D1; }
        .alert-error { background: var(--danger-bg); color: #A93B37; border-color: #F4C4C2; }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 11.5px;
            font-weight: 600;
        }
        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-warning { background: var(--warning-bg); color: #B47818; }
        .badge-danger { background: var(--danger-bg); color: var(--danger); }
        .badge-muted { background: #EDF2F7; color: #64748B; }
        .badge-blue { background: var(--blue-light); color: var(--blue); }

        /* Dashboard Grid & Bars */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow);
        }
        .stat-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .stat-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }
        .stat-icon {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            background: var(--blue-light);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stat-number {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
            font-variant-numeric: tabular-nums;
            line-height: 1.2;
        }
        .stat-sub {
            margin-top: 6px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .dashboard-cols {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 16px;
            margin-top: 16px;
            align-items: start;
        }
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .section-head h3 { margin: 0; font-size: 14.5px; font-weight: 600; color: var(--text); }
        .section-head a { font-size: 12.5px; color: var(--blue); text-decoration: none; font-weight: 500; }
        .section-head a:hover { text-decoration: underline; }

        /* Simple 7-day sales bar chart */
        .chart-bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            height: 140px;
            padding-top: 14px;
            border-bottom: 1px solid var(--border);
        }
        .chart-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            justify-content: flex-end;
        }
        .chart-bar-wrap {
            width: 100%;
            max-width: 34px;
            flex: 1;
            display: flex;
            align-items: flex-end;
        }
        .chart-bar {
            width: 100%;
            background: var(--blue);
            border-radius: 4px 4px 0 0;
            min-height: 4px;
            transition: background 0.15s ease;
        }
        .chart-bar:hover { background: var(--blue-dark); }
        .chart-bar.empty { background: #E5EAF0; }
        .chart-labels {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 6px;
        }
        .chart-label-item {
            flex: 1;
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
        }

        .bar-row { margin-bottom: 12px; }
        .bar-row:last-child { margin-bottom: 0; }
        .bar-meta { display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 4px; }
        .bar-track { height: 7px; background: #EDF2F7; border-radius: 4px; overflow: hidden; }
        .bar-fill { height: 100%; background: var(--blue); border-radius: 4px; }
        .bar-fill--qris { background: var(--success); }
        .bar-fill--transfer { background: var(--warning); }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            padding: 0;
            margin: 16px 0 0;
            flex-wrap: wrap;
        }
        .pagination li a, .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            text-decoration: none;
            font-size: 12.5px;
            background: var(--surface);
        }
        .pagination li.active span {
            background: var(--blue);
            color: #fff;
            border-color: var(--blue);
        }
        .pagination li.disabled span { color: var(--text-muted); cursor: default; }
        .pagination li a:hover { background: var(--blue-light); color: var(--blue); border-color: var(--blue-light); }

        /* Guest Auth Layout */
        .guest-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--bg);
        }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .dashboard-cols { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -240px;
                z-index: 40;
                transition: left 0.2s ease;
            }
            .sidebar.open { left: 0; }
            .mobile-menu-btn { display: inline-flex; }
            .content-area { padding: 16px; }
            .stats-grid { grid-template-columns: 1fr; }
        }

        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            body { background: #fff; }
            .content-area { padding: 0; }
            .card { border: none; box-shadow: none; padding: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
        <div class="app-shell">
            @include('partials.sidebar')

            <div class="main-wrapper">
                <header class="topbar no-print">
                    <div class="topbar-left">
                        <button type="button" class="mobile-menu-btn" onclick="document.getElementById('app-sidebar').classList.toggle('open')" aria-label="Menu">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                        </button>
                        <h1 class="topbar-title">@yield('page_title', 'SinarPOS')</h1>
                    </div>
                    <div class="topbar-date">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </div>
                </header>

                <main class="content-area">
                    @include('partials.alert')
                    @yield('content')
                </main>
            </div>
        </div>
    @endauth

    @guest
        <div class="guest-shell">
            <div style="width: 100%; max-width: 400px;">
                @include('partials.alert')
                @yield('content')
            </div>
        </div>
    @endguest

    @stack('scripts')
</body>
</html>
