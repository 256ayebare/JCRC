@extends('layouts.jcrc')

@section('title', 'About JCRC')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="fw-bold text-jcrc mb-3">About Joint Clinical Research Centre (JCRC)</h1>
            <p class="lead text-muted mb-4">
                Located in Lubowa, Kampala, Uganda, JCRC is a leading centre for clinical research,
                specialized healthcare services, and HIV/AIDS care and treatment.
            </p>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="text-jcrc fw-semibold mb-3">About This Appointment System</h4>
                    <p>
                        The JCRC Online Patient Appointment Scheduling System makes it easy for patients to
                        register, check healthcare provider availability, and request appointments without
                        having to travel physically to the facility just to make a booking.
                    </p>
                    <p class="mb-0">
                        Healthcare providers, receptionists, and administrators can review requests, confirm
                        schedules, prevent double bookings, and keep patients updated on their appointment status.
                    </p>
                </div>
            </div>
            <a href="{{ route('register') }}" class="btn btn-jcrc">Create a Patient Account</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-primary ms-2">Contact Us</a>
        </div>
    </div>
</div>
@endsection