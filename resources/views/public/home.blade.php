@extends('layouts.jcrc')

@section('title', 'Home')

@section('content')
<section class="hero-jcrc py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Online Patient Appointment Scheduling</h1>
                <p class="lead mb-4">
                    Book, reschedule, and manage your appointments at the Joint Clinical Research Centre (JCRC),
                    Lubowa, Uganda — conveniently from anywhere.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold text-jcrc">
                        Register as a Patient
                    </a>
                    <a href="{{ route('services') }}" class="btn btn-outline-light btn-lg">
                        View Healthcare Services
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-jcrc mb-0">Featured Healthcare Services</h2>
        <a href="{{ route('services') }}" class="btn btn-outline-primary btn-sm">See All Services</a>
    </div>

    <div class="row g-4">
        @forelse ($services as $service)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-jcrc fw-semibold">{{ $service->name }}</h5>
                        <p class="card-text text-muted small">
                            {{ $service->description ?? 'Professional outpatient appointment service at JCRC Lubowa.' }}
                        </p>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        <span class="badge bg-light text-dark border">
                            Duration: {{ $service->duration_minutes }} mins
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No services are available yet. Run the database seeder to add default services.</div>
            </div>
        @endforelse
    </div>
</section>
@endsection