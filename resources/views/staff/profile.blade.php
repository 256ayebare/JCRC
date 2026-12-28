<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Profile &amp; Settings | JCRC Lubowa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
            --jcrc-blue: #1a73e8;
            --jcrc-bg: #f4f7fb;
        }

        body {
            background-color: var(--jcrc-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1f2937;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e5ecf4;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.65rem 0.9rem;
            border-radius: 0.6rem;
            color: #4b5563;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .nav-link-item:hover,
        .nav-link-item.active {
            background: rgba(13, 59, 102, 0.08);
            color: var(--jcrc-navy);
            font-weight: 600;
        }

        .portal-card {
            background: #ffffff;
            border: 1px solid #e5ecf4;
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(13, 59, 102, 0.04);
        }
    </style>
</head>
<body>
@php
    $user = $user ?? Auth::user();
@endphp

@if (Auth::check() && Auth::user()->role === 'admin')
    <div class="portal-card p-4 p-md-5 mt-4">
        <h5 class="fw-bold mb-1" style="color: var(--jcrc-navy);">
            <i class="bi bi-person-plus me-1"></i> Add or Promote Admin Account
        </h5>
        <p class="text-muted small mb-3">
            Enter an email address to create a new admin account or promote an existing user to <strong>admin</strong>.
        </p>

        <form method="POST" action="{{ route('staff.admins.store') }}">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="admin_name" class="form-label small fw-semibold">Full Name</label>
                    <input id="admin_name" type="text" name="name" value="{{ old('name') }}"
                           class="form-control" required placeholder="e.g. Dr. Sarah Namukasa">
                </div>
                <div class="col-md-6">
                    <label for="admin_email" class="form-label small fw-semibold">Admin Email Address</label>
                    <input id="admin_email" type="email" name="email" value="{{ old('email') }}"
                           class="form-control" required placeholder="admin@jcrc.org.ug">
                </div>
            </div>

            <div class="mb-4">
                <label for="admin_password" class="form-label small fw-semibold">
                    Initial Password <span class="text-muted fw-normal">(required for new accounts, min. 8 chars)</span>
                </label>
                <input id="admin_password" type="password" name="password"
                       class="form-control" placeholder="Set initial password">
            </div>

            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-shield-plus me-1"></i> Grant Admin Access
            </button>
        </form>
    </div>
@endif

            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('staff.dashboard') }}" class="nav-link-item">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('staff.profile.edit') }}" class="nav-link-item active">
                    <i class="bi bi-person-gear"></i> Profile Settings
                </a>
                <a href="{{ route('staff.appointments.print') }}" class="nav-link-item">
                    <i class="bi bi-printer"></i> Print Report
                </a>
                <a href="{{ route('staff.appointments.export.csv') }}" class="nav-link-item">
                    <i class="bi bi-filetype-csv"></i> Export CSV
                </a>
                <a href="{{ route('home') }}" class="nav-link-item">
                    <i class="bi bi-globe"></i> Public Home
                </a>
            </nav>
        </div>

        <div class="small text-muted px-2 pt-3 border-top">
            <div><i class="bi bi-calendar3 me-1"></i> {{ now()->format('Y-m-d') }}</div>
            <div>Lubowa Hill, Kampala</div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-grow-1 min-vh-100 d-flex flex-column">
        {{-- Mobile Topbar --}}
        <nav class="navbar navbar-light bg-white border-bottom d-lg-none px-3">
            <a class="navbar-brand fw-bold" href="{{ route('staff.dashboard') }}" style="color: var(--jcrc-navy);">
                <i class="bi bi-hospital text-primary me-1"></i> JCRC Staff
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            </div>
        </nav>

        <main class="container-fluid p-4" style="max-width: 820px;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="color: var(--jcrc-navy);">Admin Profile &amp; Settings</h3>
                    <p class="text-muted small mb-0">Update your account name, email address, or password.</p>
                </div>
                <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="portal-card p-4 p-md-5">
                <form method="POST" action="{{ route('staff.profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Full Name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                        >
                    </div>

                    <hr class="my-4">
                    <p class="small text-muted mb-3">
                        Leave the password fields empty if you want to keep your current password.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">New Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimum 8 characters"
                            >
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Repeat new password"
                            >
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('staff.dashboard') }}" class="btn btn-light border px-4">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-check2 me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>