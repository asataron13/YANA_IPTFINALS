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
        body {
            font-family: 'Instrument Sans', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at left top, rgba(59, 130, 246, 0.18), transparent 28%),
                radial-gradient(circle at right bottom, rgba(14, 165, 233, 0.14), transparent 24%),
                linear-gradient(135deg, #dbeafe 0%, #eff6ff 45%, #f8fafc 100%);
        }

        .auth-card {
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 28px;
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.16);
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(18px);
        }

        .auth-heading {
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .auth-kicker {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            background: rgba(29, 78, 216, 0.08);
            color: #1d4ed8;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .form-control {
            border-radius: 16px;
            padding: 0.82rem 0.95rem;
        }

        .btn {
            border-radius: 999px;
            font-weight: 700;
            padding: 0.85rem 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            border: 0;
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.22);
        }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-xl-4">
                <div class="card auth-card">
                    <div class="card-body p-4 p-lg-5">
                        <div class="mb-4">
                            <span class="auth-kicker">Mini-Capstone Project</span>
                            <h2 class="auth-heading mb-2">Facility Reservation System</h2>
                            <p class="text-muted mb-0">Barangay facility requests, printable gate passes, and QR-based verification in one clean workflow.</p>
                        </div>
                        @include('partials.alerts')
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
