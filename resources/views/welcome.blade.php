<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JCRC Lubowa | Patient Appointment Scheduling System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
            --jcrc-blue: #1a73e8;
            --jcrc-teal: #20c997;
            --jcrc-bg: #f4f7fb;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--jcrc-bg);
            color: #1f2937;
        }

        .jcrc-navbar {
            background-color: rgba(13, 59, 102, 0.92);
            backdrop-filter: blur(8px);
        }

        section[id] {
            scroll-margin-top: 60px;
        }

        .hero-section {
            position: relative;
            min-height: 92vh;
            display: flex;
            align-items: center;
            background:
                linear-gradient(135deg, rgba(13, 59, 102, 0.88) 0%, rgba(16, 42, 67, 0.80) 55%, rgba(13, 59, 102, 0.88) 100%),
                url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            color: #ffffff;
            padding-top: 76px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #e6f2ff;
            padding: 0.4rem 0.95rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .feature-card {
            border: 1px solid #e5ecf4;
            border-radius: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(13, 59, 102, 0.08);
        }

        .service-card {
            border: 0;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .service-card:focus-within {
            outline: 3px solid var(--jcrc-blue);
            outline-offset: 2px;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            background: rgba(13, 59, 102, 0.08);
            color: var(--jcrc-navy);
        }

        .step-number {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--jcrc-navy);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .footer-bar {
            background: #0a2540;
            color: #cbd5e1;
        }
    </style>
</head>
<body>
@php
   $dashboardUrl = '#';
    if (Auth::check()) {
        $dashboardUrl = match (Auth::user()->role) {
        'patient' => route('patient.dashboard'),
        'doctor'  => route('doctor.dashboard'),
        default   => route('staff.dashboard'),
    };
}
@endphp

    {{-- Top Navigation --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top jcrc-navbar shadow-sm">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-hospital fs-4 text-info"></i>
                <span>JCRC Lubowa</span>
                <span class="badge bg-primary fw-semibold ms-1" style="font-size: 0.7rem;">Appointments</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                 <a href="{{ $dashboardUrl }}"
                  class="btn btn-light btn-sm fw-semibold px-3">
                   <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                @else
                        <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                           class="btn btn-outline-light btn-sm fw-semibold px-3 text-uppercase">
                            Login
                        </a>
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}"
                           class="btn btn-primary btn-sm fw-semibold px-3 text-uppercase">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <header class="hero-section">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="hero-badge mb-4">
                        <i class="bi bi-shield-check text-info"></i>
                        <span>Joint Clinical Research Centre — Lubowa</span>
                    </div>

                    <h1 class="display-4 fw-bold mb-3">
                        Patients Appointment Scheduling System
                    </h1>

                    <p class="lead text-light opacity-75 mx-auto mb-4" style="max-width: 680px;">
                        Skip the waiting line. Easily browse available clinical sessions, book appointments with our
                        experienced medical staff, and track your visit status online at your convenience.
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                        @auth
                            <a href="{{ $dashboardUrl }}" class="btn btn-light btn-lg px-4 fw-semibold shadow" style="color: var(--jcrc-navy);">
                                <i class="bi bi-calendar2-check me-2"></i>Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-semibold shadow" style="color: var(--jcrc-navy);">
                                <i class="bi bi-person-plus me-2"></i>Register as a Patient
                            </a>
                        @endauth
                        <a href="#services" class="btn btn-outline-light btn-lg px-4 fw-semibold">
                            <i class="bi bi-clipboard2-pulse me-2"></i>View Healthcare Services
                        </a>
                    </div>

                    @guest
                        <p class="mt-3 mb-0">
                            Already registered?
                            <a href="{{ route('login') }}" class="text-white fw-semibold">Sign in</a>
                        </p>
                    @endguest

                    <div class="row g-3 justify-content-center mt-5 pt-3 border-top border-light border-opacity-25">
                        <div class="col-6 col-md-3">
                            <div class="fw-bold fs-4">24/7</div>
                            <div class="small text-light opacity-75">Online Booking</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="fw-bold fs-4">Real-Time</div>
                            <div class="small text-light opacity-75">Slot Availability</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="fw-bold fs-4">Instant</div>
                            <div class="small text-light opacity-75">Confirmation Codes</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="fw-bold fs-4">Secure</div>
                            <div class="small text-light opacity-75">Patient Records</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Bookable Services --}}
    <section id="services" class="pt-5">
        <div class="container pt-4">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold" style="color: #0b4f88;">Healthcare Services</h2>
                <p class="text-muted mb-0">Select from our available appointment services at JCRC Lubowa.</p>
            </div>

            <div class="row g-4">
                @forelse ($services as $service)
                    <div class="col-md-6">
                        <div class="card h-100 bg-white feature-card service-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="fw-semibold mb-0" style="color: #0b4f88;">{{ $service->name }}</h5>
                                <span class="badge bg-primary">{{ $service->duration_minutes }} mins</span>
                            </div>
                            <p class="text-muted mb-3">
                                {{ $service->description ?? 'Scheduled consultation and care with a JCRC healthcare provider.' }}
                            </p>
                            <div class="mt-auto">
                                {{-- stretched-link makes the whole card clickable --}}
                                <a href="{{ route('services.book', $service) }}"
                                   class="btn btn-outline-primary btn-sm stretched-link"
                                   aria-label="Book Appointment: {{ $service->name }}">
                                    Book Appointment
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info mb-0">No healthcare services are open for booking right now.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Highlights --}}
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: var(--jcrc-navy);">Streamlined Clinic Scheduling</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Designed for patients, doctors, and clinic administrators at JCRC Lubowa.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 bg-white feature-card p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <h5 class="fw-bold">Verified Clinic Slots</h5>
                        <p class="text-muted mb-0">
                            View open doctor sessions and real-time slot capacity before you travel to the clinic.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 bg-white feature-card p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-qr-code"></i>
                        </div>
                        <h5 class="fw-bold">Instant Appointment Code</h5>
                        <p class="text-muted mb-0">
                            Receive a unique booking reference number immediately upon scheduling for quick check-in.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 bg-white feature-card p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-bell"></i>
                        </div>
                        <h5 class="fw-bold">Live Status Tracking</h5>
                        <p class="text-muted mb-0">
                            Monitor whether your appointment is pending, confirmed, rescheduled, or completed—and cancel easily if plans change.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="how-it-works" class="py-5 bg-white border-top border-bottom">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: var(--jcrc-navy);">How It Works</h2>
                <p class="text-muted">Book your visit in three simple steps.</p>
            </div>

            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="step-number mb-3">1</div>
                    <h5 class="fw-bold">Create an Account</h5>
                    <p class="text-muted mb-0">Register once with your patient details to unlock your personal portal.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-number mb-3">2</div>
                    <h5 class="fw-bold">Choose Service &amp; Slot</h5>
                    <p class="text-muted mb-0">Select your required clinic service, preferred doctor, and available time slot.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-number mb-3">3</div>
                    <h5 class="fw-bold">Confirm &amp; Visit</h5>
                    <p class="text-muted mb-0">Save your appointment number and arrive at JCRC Lubowa on your scheduled date.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="contact" class="footer-bar py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small">
                <strong>JCRC Lubowa</strong> &mdash; Plot 101 Lubowa Hill, Entebbe Road, Kampala, Uganda
            </div>
            <div class="small">
                &copy; {{ date('Y') }} JCRC Lubowa Patient Appointment Scheduling System
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>