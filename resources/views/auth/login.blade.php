<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | JCRC Lubowa Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
            --jcrc-blue: #1a73e8;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background:
                linear-gradient(135deg, rgba(13, 59, 102, 0.85) 0%, rgba(32, 201, 151, 0.35) 100%),
                url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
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
            <a href="{{ route('home') }}" class="brand-pill mb-3">
                <i class="bi bi-hospital fs-5 text-primary"></i>
                <span>JCRC Lubowa</span>
            </a>
            <h2 class="fw-bold mb-1" style="color: var(--jcrc-navy);">Welcome Back!</h2>
            <p class="text-muted small mb-0">Login with your details to continue</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 small">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="you@example.com"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">
                        Remember me
                    </label>
                </div>
                <a href="{{ route('home') }}" class="small text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1"></i>Home
                </a>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                Login
            </button>
        </form>

        <div class="text-center mt-4 small text-muted">
            Don't have an account?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--jcrc-navy);">
                Sign Up
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>