<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Exam Reports') — Exam Report Module</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 240px;
            --primary: #4f46e5;
            --primary-dark: #3730a3;
        }

        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
            margin: 0;
            letter-spacing: .3px;
        }

        .sidebar-brand small {
            color: #a5b4fc;
            font-size: .72rem;
        }

        .sidebar-nav {
            padding: 1rem 0;
            flex: 1;
        }

        .sidebar-nav .nav-label {
            color: #818cf8;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: .5rem 1.25rem .25rem;
        }

        .sidebar-nav .nav-link {
            color: #c7d2fe;
            padding: .55rem 1.25rem;
            border-radius: 0;
            font-size: .875rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: background .15s, color .15s;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }

        .sidebar-nav .nav-link i {
            font-size: 1rem;
            width: 1.2rem;
            text-align: center;
        }

        /* ── Main ── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .breadcrumb {
            margin: 0;
            font-size: .82rem;
        }

        .topbar .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
        }

        .page-content {
            padding: 1.75rem;
            flex: 1;
        }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 1px 2px rgba(0,0,0,.05);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.25rem;
        }

        /* ── Stat cards ── */
        .stat-card {
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: .78rem;
            opacity: .85;
            margin-top: .2rem;
        }

        .bg-correct   { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-incorrect { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-skipped   { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-score     { background: linear-gradient(135deg, #6366f1, #4f46e5); }

        /* ── Tables ── */
        .table thead th {
            background: #f8fafc;
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .table td {
            vertical-align: middle;
            font-size: .875rem;
            color: #334155;
        }

        /* ── Badges ── */
        .badge-correct   { background: #dcfce7; color: #166534; }
        .badge-incorrect { background: #fee2e2; color: #991b1b; }
        .badge-skipped   { background: #fef9c3; color: #854d0e; }

        /* ── Rank medal ── */
        .rank-1 { color: #f59e0b; font-weight: 700; }
        .rank-2 { color: #94a3b8; font-weight: 700; }
        .rank-3 { color: #b45309; font-weight: 700; }

        /* ── Question card ── */
        .question-card {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #fff;
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .question-card .q-header {
            background: #f8fafc;
            padding: .75rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: flex-start;
            gap: .75rem;
        }

        .question-card .q-number {
            background: var(--primary);
            color: #fff;
            border-radius: 6px;
            width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .question-card .q-text {
            font-size: .9rem;
            font-weight: 500;
            color: #1e293b;
            line-height: 1.5;
        }

        .question-card .q-body {
            padding: .75rem 1rem;
        }

        .option-row {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .45rem .75rem;
            border-radius: 8px;
            margin-bottom: .35rem;
            font-size: .875rem;
            border: 1px solid transparent;
            transition: background .1s;
        }

        .option-row.option-correct {
            background: #f0fdf4;
            border-color: #86efac;
            color: #166534;
            font-weight: 500;
        }

        .option-row.option-wrong {
            background: #fff1f2;
            border-color: #fca5a5;
            color: #991b1b;
            font-weight: 500;
        }

        .option-row.option-neutral {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #475569;
        }

        .option-key {
            width: 24px; height: 24px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .72rem;
            font-weight: 700;
            flex-shrink: 0;
            background: rgba(0,0,0,.06);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .25rem .65rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
        }

        /* ── Pagination ── */
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            color: var(--primary);
            border-color: #e2e8f0;
            font-size: .82rem;
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff !important;
            font-weight: 700;
        }

        .pagination .page-item.disabled .page-link {
            color: #cbd5e1;
        }

        /* ── Avatar ── */
        .avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #818cf8, #6366f1);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-mortarboard-fill text-indigo-300" style="color:#a5b4fc;font-size:1.3rem;"></i>
            <h5>Exam Reports</h5>
        </div>
        <small>Report Management Module</small>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Reports</div>
        <a href="{{ route('exams.index') }}"
           class="nav-link {{ request()->routeIs('exams.index') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap"></i> All Exams
        </a>
        <a href="{{ route('questions.index') }}"
           class="nav-link {{ request()->routeIs('questions.index') ? 'active' : '' }}">
            <i class="bi bi-list-ol"></i> All Questions
        </a>
        @if(request()->route('exam'))
        <a href="{{ route('exams.questions', request()->route('exam')) }}"
           class="nav-link {{ request()->routeIs('exams.questions') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Exam Questions
        </a>
        @endif
    </nav>
</aside>

{{-- Main --}}
<div class="main-wrapper">
    <div class="topbar">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('exams.index') }}">Exams</a></li>
                @yield('breadcrumb')
            </ol>
        </nav>
        <span class="text-muted" style="font-size:.8rem;">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->format('d M Y') }}
        </span>
    </div>

    <main class="page-content">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
