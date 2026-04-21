<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Facility Reservation System') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #0f172a;
            --brand-blue: #1d4ed8;
            --brand-sky: #dbeafe;
            --brand-panel: rgba(255, 255, 255, 0.78);
            --brand-text: #0f172a;
            --brand-muted: #64748b;
            --brand-border: rgba(148, 163, 184, 0.22);
            --brand-shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
            --brand-radius: 22px;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            color: var(--brand-text);
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.15), transparent 30%),
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.12), transparent 28%),
                linear-gradient(180deg, #eef4ff 0%, #f7f9fc 42%, #eef3f8 100%);
            min-height: 100vh;
        }

        .navbar {
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.78) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .nav-link {
            border-radius: 999px;
            color: #334155;
            font-weight: 600;
            padding: 0.55rem 0.9rem !important;
        }

        .nav-link:hover,
        .nav-link:focus {
            background: rgba(29, 78, 216, 0.08);
            color: var(--brand-blue);
        }

        .card {
            border: 1px solid var(--brand-border);
            border-radius: var(--brand-radius);
            background: var(--brand-panel);
            box-shadow: var(--brand-shadow);
            backdrop-filter: blur(12px);
        }

        .hero-card {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at top right, rgba(191, 219, 254, 0.22), transparent 28%),
                linear-gradient(135deg, #0f172a 0%, #183b8c 58%, #2563eb 100%);
            color: #fff;
            border: 0;
        }

        .hero-card::after {
            content: '';
            position: absolute;
            inset: auto -10% -35% auto;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.09);
        }

        .page-title {
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .section-title {
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .badge-status {
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.5rem 0.75rem;
            border-radius: 999px;
            letter-spacing: 0.04em;
        }

        .stat-card .stat-label {
            color: var(--brand-muted);
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .stat-card .stat-value {
            font-size: 2.3rem;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.04em;
            margin-top: 0.55rem;
        }

        .soft-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 999px;
            padding: 0.45rem 0.85rem;
            background: rgba(255, 255, 255, 0.14);
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .card-header-clean {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.1rem;
        }

        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }

        .table thead th {
            font-size: 0.76rem;
            text-transform: uppercase;
            color: var(--brand-muted);
            letter-spacing: 0.08em;
            border-bottom-color: rgba(148, 163, 184, 0.18);
            padding-top: 0;
        }

        .table tbody td {
            padding-top: 1rem;
            padding-bottom: 1rem;
            border-color: rgba(148, 163, 184, 0.12);
            vertical-align: middle;
        }

        .list-group-item {
            background: transparent;
            border-color: rgba(148, 163, 184, 0.12);
        }

        .btn {
            border-radius: 999px;
            font-weight: 700;
            padding-inline: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            border-color: transparent;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.22);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(135deg, #1e40af, #1d4ed8);
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            border-color: rgba(148, 163, 184, 0.32);
            padding: 0.8rem 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(37, 99, 235, 0.45);
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.12);
        }

        .surface-note {
            background: linear-gradient(180deg, rgba(219, 234, 254, 0.65), rgba(255, 255, 255, 0.9));
            border-radius: 18px;
            border: 1px solid rgba(191, 219, 254, 0.7);
            padding: 1rem 1.1rem;
        }

        @media (max-width: 991.98px) {
            .navbar .d-flex.align-items-center.gap-3 {
                margin-top: 1rem;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Facility Reservation</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.facilities.index') }}">Facilities</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.index') }}">Reports</a></li>
                        @elseif(auth()->user()->isStaff())
                            <li class="nav-item"><a class="nav-link" href="{{ route('staff.reservations.index') }}">Reservations</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('staff.verification.form') }}">Verify QR</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('resident.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('resident.reservations.index') }}">My Reservations</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('resident.reservations.create') }}">New Request</a></li>
                        @endif
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <div class="text-end">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <small class="text-muted text-capitalize">{{ auth()->user()->role }}</small>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-dark btn-sm">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
