@extends('layouts.jcrc')

@section('title', 'Healthcare Services')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-jcrc">Healthcare Services</h1>
        <p class="text-muted">Select from our available appointment services at JCRC Lubowa.</p>
    </div>

    <div class="row g-4">
        @forelse ($services as $service)
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title text-jcrc fw-semibold mb-0">{{ $service->name }}</h5>
                            <span class="badge bg-primary">{{ $service->duration_minutes }} mins</span>
                        </div>
                        <p class="card-text text-muted mb-3">
                            {{ $service->description ?? 'Scheduled consultation and care with a JCRC healthcare provider.' }}
                        </p>
                        <a href="{{ auth()->check() ? route('patient.dashboard') : route('login') }}" class="btn btn-outline-primary btn-sm">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No healthcare services have been added yet.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection