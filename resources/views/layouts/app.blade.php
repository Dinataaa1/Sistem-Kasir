<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Sinar Baru - Sistem Kasir & Stok')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.5;
            font-size: 14px;
        }
        nav {
            background: #0f172a;
            border-bottom: 1px solid #1e293b;
        }
        .nav-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        nav .brand {
            color: #f8fafc;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            letter-spacing: -0.2px;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 16px;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }
        nav ul li a {
            color: #94a3b8;
            text-decoration: none;
            padding: 6px 2px;
            font-weight: 500;
        }
        nav ul li a:hover { color: #f8fafc; }
        nav ul li a.active {
            color: #ffffff;
            border-bottom: 2px solid #14b8a6;
        }
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            font-size: 13px;
        }
        .btn-logout {
            background: transparent;
            border: 1px solid #475569;
            color: #e2e8f0;
            padding: 4px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-logout:hover { background: #1e293b; color: #fff; }
        .nav-guest-link { color: #e2e8f0; text-decoration: none; font-weight: 500; }

        main {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 24px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 20px 24px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }
        .page-header h2 { margin: 0; font-size: 20px; color: #0f172a; }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 12px;
            background: #fff;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 9px 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f1f5f9;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }
        .num { text-align: right; font-variant-numeric: tabular-nums; }

        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; border: 1px solid transparent; }
        .alert-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

        .btn {
            display: inline-block;
            padding: 7px 14px;
            background: #0f766e;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }
        .btn:hover { background: #0d5f59; }
        .btn-secondary { background: #475569; }
        .btn-secondary:hover { background: #334155; }
        .btn-danger { background: #b91c1c; }
        .btn-danger:hover { background: #991b1b; }
        .btn-warning { background: #b45309; }
        .btn-warning:hover { background: #92400e; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        form.inline { display: inline; }

        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #334155; font-size: 13px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 14px;
            background: #fff;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #0f766e;
        }
        .error { color: #b91c1c; font-size: 12px; margin-top: 4px; }
        .readonly {
            background: #f1f5f9;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            color: #334155;
        }
        .filter-bar {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-muted { background: #e2e8f0; color: #475569; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-top: 16px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 18px 20px;
        }
        .stat-card--accent { border-left: 4px solid #0f766e; }
        .stat-card--warning { border-left: 4px solid #d97706; }
        .stat-card--info { border-left: 4px solid #2563eb; }
        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
            line-height: 1.2;
        }
        .stat-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 6px;
        }
        .stat-sub {
            margin-top: 6px;
            font-size: 12px;
            color: #64748b;
        }
        .dashboard-cols {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 18px;
            margin-top: 20px;
            align-items: start;
        }
        @media (max-width: 860px) {
            .dashboard-cols { grid-template-columns: 1fr; }
        }
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .section-head h3 { margin: 0; font-size: 15px; color: #0f172a; }
        .section-head a { font-size: 12px; color: #0f766e; text-decoration: none; font-weight: 600; }
        .section-head a:hover { text-decoration: underline; }
        .bar-row { margin-bottom: 12px; }
        .bar-row:last-child { margin-bottom: 0; }
        .bar-meta {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 4px;
        }
        .bar-track {
            height: 8px;
            background: #f1f5f9;
            border-radius: 4px;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            background: #0f766e;
            border-radius: 4px;
        }
        .bar-fill--qris { background: #2563eb; }
        .bar-fill--transfer { background: #d97706; }

        .pagination {
            display: flex;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 18px 0 4px;
            flex-wrap: wrap;
        }
        .pagination li a, .pagination li span {
            display: inline-block;
            padding: 6px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            color: #0f766e;
            text-decoration: none;
            font-size: 13px;
            background: #fff;
        }
        .pagination li.active span {
            background: #0f766e;
            color: #fff;
            border-color: #0f766e;
        }
        .pagination li.disabled span { color: #94a3b8; cursor: default; }
        .pagination li a:hover { background: #f1f5f9; }

        footer {
            max-width: 1100px;
            margin: 32px auto 20px;
            padding: 16px 24px 0;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 13px;
            text-align: center;
        }

        @media print {
            nav, footer, .no-print { display: none !important; }
            body { background: #fff; }
            main { margin: 0; padding: 0; }
            .card { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Toko Sinar Baru - Sistem Kasir & Manajemen Stok
    </footer>
</body>
</html>
