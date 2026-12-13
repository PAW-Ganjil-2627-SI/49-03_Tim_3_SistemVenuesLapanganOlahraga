<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Penyewaan Alat Olahraga' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palet dari Referensi */
            --forest-950: #051F20;
            --forest-900: #0B2B26;
            --forest-800: #163832;
            --forest-700: #235347;
            --sage-400:   #8EB69B;
            --mint-100:   #DAF1DE;
            --mint-50:    #F2FAF4;

            --bg-surface: #FFFFFF;
            --text-dark:  #051F20;
            --text-muted: #4A665E;

            --radius-lg:  16px;
            --radius-md:  10px;
            --radius-sm:  8px;
            --shadow-soft: 0 8px 24px rgba(5, 31, 32, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, var(--mint-100) 0%, #E8F6EB 100%);
            color: var(--text-dark);
            font-size: 14px;
            line-height: 1.5;
            margin: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1200px;
            margin: 1.75rem auto;
            padding: 0 1.25rem;
        }

        /* Navigation */
        .topbar {
            background-color: var(--forest-950);
            color: var(--mint-100);
            border-radius: var(--radius-lg);
            padding: 1rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: var(--shadow-soft);
            margin-bottom: 1.5rem;
        }

        .topbar-brand {
            color: var(--mint-100);
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .topbar-brand:hover {
            color: #FFFFFF;
        }

        .topbar-links {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-left: auto;
        }

        .topbar-link {
            color: var(--mint-100);
            font-size: 13px;
            font-weight: 600;
            padding: 0.45rem 0.7rem;
            border-radius: var(--radius-sm);
            text-decoration: none;
        }

        .topbar-link:hover,
        .topbar-link[aria-current="page"] {
            background-color: var(--forest-700);
            color: #FFFFFF;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 14px;
            color: #FFFFFF;
        }

        .role-badge {
            background-color: var(--forest-700);
            color: var(--mint-100);
            border: 1px solid var(--sage-400);
            font-size: 11px;
            font-weight: 600;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .main-panel {
            background-color: var(--bg-surface);
            border: 1px solid rgba(142, 182, 155, 0.45);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            box-shadow: var(--shadow-soft);
        }

        .panel-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--mint-100);
        }

        .page-title {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--forest-950);
            letter-spacing: -0.025em;
            margin: 0;
        }

        .page-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            margin: 0.25rem 0 0 0;
        }

        .section-heading {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--forest-800);
            margin: 0 0 1rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            padding: 0.55rem 1.1rem;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-primary {
            background-color: var(--forest-700);
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background-color: var(--forest-800);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--mint-100);
            color: var(--forest-900);
            border-color: var(--sage-400);
        }

        .btn-secondary:hover {
            background-color: #C7E8CD;
        }

        .btn-logout {
            background-color: var(--forest-800);
            color: var(--mint-100);
            border: 1px solid rgba(142, 182, 155, 0.35);
        }

        .btn-logout:hover {
            background-color: var(--forest-700);
        }

        .table-card {
            border: 1px solid rgba(142, 182, 155, 0.5);
            border-radius: var(--radius-md);
            overflow-x: auto;
            background-color: #FFFFFF;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
        }

        thead {
            background-color: var(--forest-900);
            color: var(--mint-100);
        }

        th {
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.9rem 0.85rem;
            white-space: nowrap;
        }

        td {
            padding: 0.85rem 0.85rem;
            border-bottom: 1px solid var(--mint-100);
            color: var(--forest-950);
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: var(--mint-50);
        }

        tbody tr:hover {
            background-color: rgba(142, 182, 155, 0.18);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .nowrap      { white-space: nowrap; }

        .badge-qty {
            display: inline-block;
            min-width: 26px;
            padding: 0.15rem 0.45rem;
            border-radius: 6px;
            background-color: var(--mint-100);
            color: var(--forest-900);
            font-weight: 600;
            text-align: center;
            font-size: 12.5px;
        }

        .badge-zero {
            color: #9BB3A6;
            font-size: 12.5px;
        }

        .price-cell {
            font-weight: 700;
            color: var(--forest-700);
            white-space: nowrap;
        }

        .action-cell {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            white-space: nowrap;
        }

        .btn-action-edit {
            background-color: var(--mint-100);
            color: var(--forest-900);
            border: 1px solid var(--sage-400);
            padding: 0.3rem 0.65rem;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-action-edit:hover {
            background-color: var(--sage-400);
            color: var(--forest-950);
        }

        .btn-action-delete {
            background-color: #FEF2F2;
            color: #B91C1C;
            border: 1px solid #FECACA;
            padding: 0.3rem 0.65rem;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-action-delete:hover {
            background-color: #FEE2E2;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: var(--forest-900);
            margin-bottom: 0.35rem;
        }

        .form-control, input, select, textarea {
            width: 100%;
            padding: 0.6rem 0.85rem;
            font-family: inherit;
            font-size: 14px;
            color: var(--forest-950);
            background-color: #FFFFFF;
            border: 1px solid var(--sage-400);
            border-radius: var(--radius-sm);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus, input:focus, select:focus {
            outline: none;
            border-color: var(--forest-700);
            box-shadow: 0 0 0 3px rgba(35, 83, 71, 0.16);
        }

        .alert-success {
            background-color: var(--forest-800);
            color: var(--mint-100);
            padding: 0.85rem 1.1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            font-size: 13.5px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="topbar" aria-label="Navigasi utama">
            <a class="topbar-brand" href="{{ route('alat.index') }}">Rental Alat Olahraga</a>
            <div class="topbar-links">
                <a class="topbar-link" href="{{ route('lapangan.index') }}">Lapangan &amp; Area</a>
            </div>
            @auth
            <div class="topbar-user">
                <span>Login sebagai: <strong>{{ auth()->user()->name }}</strong></span>
                <span class="role-badge">{{ auth()->user()->role ?? 'user' }}</span>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-logout">Keluar</button>
            </form>
            @endauth
        </nav>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>