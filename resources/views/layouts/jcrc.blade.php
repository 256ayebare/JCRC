<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JCRC Lubowa | Appointments')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
        }
        main {
            flex: 1 0 auto;
        }
        .text-jcrc {
            color: #0d3b66;
        }
        .btn-jcrc {
            background-color: #0d3b66;
            border-color: #0d3b66;
            color: #fff;
        }
        .btn-jcrc:hover {
            background-color: #092a4a;
            border-color: #092a4a;
            color: #fff;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ Route::has('home') ? route('home') : url('/') }}">
                JCRC Lubowa <span class="badge bg-primary ms-1 small">Appointments</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#jcrcNavbar"
                aria-controls="jcrcNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="jcrcNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @php $role = Auth::user()->role; @endphp

                        @if ($role === 'patient')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}"
                                    href="{{ route('patient.dashboard') }}">My Appointments</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('patient.profile.*') ? 'active' : '' }}"
                                    href="{{ route('patient.profile.edit') }}">My Profile</a>
                            </li>
                        @elseif ($role === 'doctor')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('doctor.*') ? 'active' : '' }}"
                                    href="{{ route('doctor.dashboard') }}">Doctor Schedule</a>
                            </li>
                        @elseif (in_array($role, ['admin', 'receptionist'], true))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"
                                    href="{{ route('staff.dashboard') }}">Staff Portal</a>
                            </li>
                            @if (Route::has('staff.appointments.print'))
                                <li class="nav-item">
                                    <a class="nav-link" target="_blank"
                                        href="{{ route('staff.appointments.print') }}">Print Report</a>
                                </li>
                            @endif
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route::has('home') ? route('home') : url('/') }}">Home</a>
                        </li>
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    @auth
                        <li class="nav-item text-light small">
                            <span class="fw-semibold">{{ Auth::user()->name }}</span>
                            <span class="badge bg-secondary text-uppercase ms-1">{{ Auth::user()->role }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                            </form>
                        </li>
                    @else
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                            </li>
                        @endif
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5 no-print">
        <div class="container text-center text-muted small">
            Joint Clinical Research Centre (JCRC), Lubowa, Kampala, Uganda — Patient Appointment Scheduling System
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>