<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f7fb;
            --surface: #ffffff;
            --surface-alt: #eef4ff;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --danger-dark: #b91c1c;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #dbe4ee;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --error-bg: #fee2e2;
            --error-text: #991b1b;
            --shadow: 0 10px 30px rgba(37, 99, 235, 0.08);
            --radius: 16px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, #eef4ff 0%, var(--bg) 220px);
            color: var(--text);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1100px, calc(100% - 2rem)); margin: 0 auto; }
        .nav {
            position: sticky; top: 0; z-index: 10;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(219,228,238,0.7);
        }
        .nav-inner {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1rem; padding: 1rem 0;
        }
        .brand { display: flex; flex-direction: column; }
        .brand strong { font-size: 1.1rem; color: var(--primary-dark); }
        .brand span { font-size: .8rem; color: var(--muted); }
        .nav-actions { display: flex; align-items: center; gap: .75rem; flex-wrap: wrap; }
        .user-chip {
            padding: .55rem .9rem; background: var(--surface-alt); color: var(--primary-dark);
            border-radius: 999px; font-size: .875rem; font-weight: 600;
        }
        .btn, button.btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
            padding: .7rem 1rem; border-radius: 10px; border: 1px solid transparent;
            font: inherit; font-weight: 600; cursor: pointer; transition: .2s ease;
        }
        .btn:hover, button.btn:hover { transform: translateY(-1px); }
        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 8px 20px rgba(37,99,235,.25); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary { background: #fff; border-color: var(--border); color: var(--text); }
        .btn-secondary:hover { background: #f8fafc; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: var(--danger-dark); }
        .btn-sm { padding: .45rem .75rem; font-size: .85rem; border-radius: 8px; }
        .page { padding: 2rem 0 3rem; }
        .page-header {
            display: flex; align-items: flex-end; justify-content: space-between;
            gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;
        }
        .page-header h1 { margin: 0; font-size: clamp(1.6rem, 2vw, 2.2rem); letter-spacing: -0.02em; }
        .page-header p { margin: .35rem 0 0; color: var(--muted); }
        .card {
            background: var(--surface); border: 1px solid rgba(219,228,238,.8);
            border-radius: var(--radius); box-shadow: var(--shadow);
        }
        .card-body { padding: 1.5rem; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .75rem; margin-bottom: 1.25rem; }
        .stat {
            display: flex; flex-direction: column; gap: .15rem; padding: 1rem 1.1rem;
            background: var(--surface); border: 1px solid rgba(219,228,238,.8);
            border-radius: 14px; box-shadow: var(--shadow);
        }
        .stat span { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); font-weight: 600; }
        .stat strong { font-size: 1.5rem; letter-spacing: -0.02em; }
        .stat-active strong { color: #166534; }
        .stat-inactive strong { color: #991b1b; }
        .alert { padding: .9rem 1rem; border-radius: 12px; margin-bottom: 1rem; font-weight: 500; }
        .alert-success { background: var(--success-bg); color: var(--success-text); }
        .alert-error { background: var(--error-bg); color: var(--error-text); }
        .toolbar {
            display: flex; align-items: center; justify-content: space-between;
            gap: 1rem; flex-wrap: wrap; padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border); background: #f8fbff;
        }
        .search-form { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; flex: 1; }
        .search-form input[type="search"] { width: min(340px, 100%); padding: .65rem .8rem; }
        .sort-control { display: flex; align-items: center; gap: .5rem; white-space: nowrap; }
        .sort-control label { font-size: .85rem; color: var(--muted); font-weight: 600; }
        .search-form select { width: auto; padding: .65rem .8rem; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .95rem 1rem; text-align: left; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); background: #f8fbff; }
        tr:last-child td { border-bottom: none; }
        .badge {
            display: inline-flex; padding: .3rem .65rem; border-radius: 999px;
            font-size: .75rem; font-weight: 700; letter-spacing: .02em;
        }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .actions { display: flex; gap: .5rem; flex-wrap: wrap; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1rem; }
        .field { display: flex; flex-direction: column; gap: .45rem; }
        .field.full { grid-column: 1 / -1; }
        label { font-size: .9rem; font-weight: 600; }
        input, select {
            width: 100%; padding: .8rem .9rem; border-radius: 10px; border: 1px solid var(--border);
            font: inherit; color: var(--text); background: #fff; transition: .2s;
        }
        input:focus, select:focus {
            outline: none; border-color: rgba(37,99,235,.45);
            box-shadow: 0 0 0 4px rgba(37,99,235,.12);
        }
        .error-text { color: var(--danger); font-size: .82rem; }
        .muted { color: var(--muted); }
        .auth-wrap { min-height: calc(100vh - 90px); display: grid; place-items: center; padding: 2rem 0; }
        .auth-card { width: min(480px, 100%); }
        .auth-card h1 { margin: 0 0 .35rem; font-size: 1.8rem; }
        .auth-card p { margin: 0 0 1.5rem; color: var(--muted); }
        .auth-footer { margin-top: 1.25rem; color: var(--muted); font-size: .95rem; text-align: center; }
        .auth-footer a { color: var(--primary); font-weight: 600; }
        .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1rem; }
        .detail { padding: 1rem; background: #f8fbff; border-radius: 12px; border: 1px solid #e6eef8; }
        .detail .label { font-size: .78rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); margin-bottom: .3rem; }
        .detail .value { font-weight: 600; font-size: 1rem; word-break: break-word; }
        .empty { padding: 3rem 1.5rem; text-align: center; color: var(--muted); }
        .empty strong { display: block; color: var(--text); font-size: 1.05rem; margin-bottom: .35rem; }
        .footer { padding: 1.5rem 0 2rem; color: var(--muted); font-size: .85rem; text-align: center; }
        .inline { display: inline; }
        @media (max-width: 720px) {
            .form-grid, .detail-grid { grid-template-columns: 1fr; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .nav-inner { align-items: flex-start; flex-direction: column; }
            th, td { padding: .8rem .75rem; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container nav-inner">
            <a href="{{ auth()->check() ? route('students.index') : route('login') }}" class="brand">
                <strong>Student Management System</strong>
                <span>Ashley Missy G. Paran &middot; BSIT-3B</span>
            </a>
            <div class="nav-actions">
                @auth
                    <span class="user-chip">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="page">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any() && !($hideErrorSummary ?? false))
                <div class="alert alert-error">
                    <strong>Please fix the following:</strong>
                    <ul style="margin:.5rem 0 0; padding-left:1.2rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container">&copy; {{ date('Y') }} Student Management System &mdash; Ashley Missy G. Paran, BSIT-3B</div>
    </footer>
</body>
</html>
