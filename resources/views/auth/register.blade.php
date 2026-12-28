<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patient Registration | JCRC Lubowa Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background:
                linear-gradient(135deg, rgba(13, 59, 102, 0.85) 0%, rgba(32, 201, 151, 0.35) 100%),
                url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        }

        .auth-card {
            width: 100%;
            max-width: 560px;
            background: #ffffff;
            border-radius: 1rem;
            border: none;
            box-shadow: 0 20px 45px rgba(10, 37, 64, 0.22);
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--jcrc-navy);
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="card auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="brand-pill mb-2">
                <i class="bi bi-hospital fs-5 text-primary"></i>
                <span>JCRC Lubowa</span>
            </a>
            <h2 class="fw-bold mb-1" style="color: var(--jcrc-navy);">Patient Account Creation</h2>
            <p class="text-muted small mb-0">Fill in all the fields with your personal information</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold small">Full Name</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="e.g. Sarah Nakato"
                    required
                    autofocus
                >
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="you@example.com"
                        required
                    >
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                    <input
                        id="phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="form-control @error('phone') is-invalid @enderror"
                        placeholder="+256 7XX XXX XXX"
                    >
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="national_id" class="form-label fw-semibold small">ID / Patient Number</label>
                    <input
                        id="national_id"
                        type="text"
                        name="national_id"
                        value="{{ old('national_id') }}"
                        class="form-control"
                        placeholder="Optional ID number"
                    >
                </div>
                <div class="col-md-6">
                    <label for="date_of_birth" class="form-label fw-semibold small">Date of Birth</label>
                    <input
                        id="date_of_birth"
                        type="date"
                        name="date_of_birth"
                        value="{{ old('date_of_birth') }}"
                        class="form-control"
                    >
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label fw-semibold small">Address</label>
                <input
                    id="address"
                    type="text"
                    name="address"
                    value="{{ old('address') }}"
                    class="form-control"
                    placeholder="Residential address"
                >
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Create password"
                        required
                    >
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Repeat password"
                        required
                    >
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="reset" class="btn btn-light border w-50 fw-semibold py-2">
                    Reset
                </button>
                <button type="submit" class="btn btn-primary w-50 fw-semibold py-2">
                    Create Account
                </button>
            </div>
        </form>

        <div class="text-center mt-4 small text-muted">
            Already have an account?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--jcrc-navy);">
                Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>