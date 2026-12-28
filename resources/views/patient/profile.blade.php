<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile &amp; Settings | JCRC Lubowa Appointments</title>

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
    $profile = $user->patientProfile ?? null;
@endphp

<div class="d-flex">
    {{-- Sidebar --}}
    <aside class="sidebar d-none d-lg-flex flex-column justify-content-between p-3 sticky-top">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom">
                <i class="bi bi-hospital fs-4 text-primary"></i>
                <div>
                    <div class="fw-bold" style="color: var(--jcrc-navy); line-height: 1.1;">JCRC Lubowa</div>
                    <small class="text-muted">Patient Portal</small>
                </div>
            </div>

            <div class="p-3 rounded-3 bg-light mb-3">
                <div class="fw-semibold text-truncate">{{ $user->name ?? 'Patient' }}</div>
                <div class="small text-muted text-truncate">{{ $user->email ?? '' }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Log Out
                    </button>
                </form>
            </div>

            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('patient.dashboard') }}" class="nav-link-item">
                    <i class="bi bi-house-door"></i> Home
                </a>
                <a href="{{ route('patient.dashboard') }}#book-session" class="nav-link-item">
                    <i class="bi bi-calendar-plus"></i> Book Session
                </a>
                <a href="{{ route('patient.dashboard') }}#my-bookings" class="nav-link-item">
                    <i class="bi bi-journal-check"></i> My Bookings
                </a>
                <a href="{{ route('patient.profile.edit') }}" class="nav-link-item active">
                    <i class="bi bi-person-gear"></i> Settings
                </a>
            </nav>
        </div>

        <div class="small text-muted px-2 pt-3 border-top">
            <div><i class="bi bi-calendar3 me-1"></i> {{ now()->format('Y-m-d') }}</div>
            <div>Lubowa Hill, Kampala</div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-grow-1 min-vh-100 d-flex flex-column">
        <nav class="navbar navbar-light bg-white border-bottom d-lg-none px-3">
            <span class="navbar-brand fw-bold" style="color: var(--jcrc-navy);">
                <i class="bi bi-hospital text-primary me-1"></i> JCRC Lubowa
            </span>
            <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary btn-sm">Back to Home</a>
        </nav>

        <main class="container-fluid p-4" style="max-width: 820px;">
            <div class="mb-4">
                <h3 class="fw-bold mb-1" style="color: var(--jcrc-navy);">Profile &amp; Settings</h3>
                <p class="text-muted small mb-0">Keep your personal contact details up to date for appointment notifications.</p>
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
                <form method="POST" action="{{ route('patient.profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-semibold">Full Name</label>
                            <input id="name" type="text" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address</label>
                            <input id="email" type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                            <input id="phone" type="text" name="phone"
                                   value="{{ old('phone', $profile->phone ?? $user->phone ?? '') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="+256 7XX XXX XXX">
                        </div>
                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label small fw-semibold">Date of Birth</label>
                            <input id="date_of_birth" type="date" name="date_of_birth"
                                   value="{{ old('date_of_birth', $profile->date_of_birth ?? '') }}"
                                   class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="national_id" class="form-label small fw-semibold">ID / Patient Number</label>
                            <input id="national_id" type="text" name="national_id"
                                   value="{{ old('national_id', $profile->national_id ?? '') }}"
                                   class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="address" class="form-label small fw-semibold">Residential Address</label>
                            <input id="address" type="text" name="address"
                                   value="{{ old('address', $profile->address ?? '') }}"
                                   class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('patient.dashboard') }}" class="btn btn-light border px-4">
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