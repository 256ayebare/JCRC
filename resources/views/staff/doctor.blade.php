@extends('layouts.jcrc')

@section('title', 'Doctor Dashboard')

@section('content')
<div class="container py-4">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-4">
        <h2 class="fw-bold text-jcrc mb-1">Doctor Schedule — {{ $user->name }}</h2>
        <p class="text-muted mb-0">
            {{ $user->staffProfile->department ?? 'Clinical Unit' }}
            @if (!empty($user->staffProfile->specialty))
                • {{ $user->staffProfile->specialty }}
            @endif
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <form method="GET" action="{{ route('doctor.dashboard') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search ?? '' }}"
                        class="form-control form-control-sm"
                        placeholder="Search code, patient name, patient #, or service..."
                    >
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        @foreach (['pending', 'confirmed', 'completed', 'rescheduled', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected(($statusFilter ?? '') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-jcrc">Filter</button>
                    <a href="{{ route('doctor.dashboard') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-body">
            @if ($appointments->isEmpty())
                <p class="text-muted mb-0">No appointments found.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Code &amp; Date</th>
                                <th>Patient</th>
                                <th>Service &amp; Reason</th>
                                <th>Status &amp; Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appointments as $appointment)
                                @php
                                    $badgeClass = match ($appointment->status) {
                                        'confirmed' => 'bg-success',
                                        'completed' => 'bg-primary',
                                        'cancelled' => 'bg-danger',
                                        'rescheduled' => 'bg-info text-dark',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp
                                <tr>
                                    <td class="small">
                                        <div class="fw-bold">{{ $appointment->appointment_code }}</div>
                                        <div>{{ $appointment->appointment_date->format('d M Y') }}</div>
                                        <div class="text-muted">{{ substr($appointment->start_time, 0, 5) }}</div>
                                        <span class="badge {{ $badgeClass }} text-uppercase mt-1">{{ $appointment->status }}</span>
                                    </td>
                                    <td class="small">
                                        <div class="fw-semibold">{{ $appointment->patient->name }}</div>
                                        <div class="text-muted">{{ $appointment->patient->patientProfile->patient_number ?? '—' }}</div>
                                        <div class="text-muted">{{ $appointment->patient->phone ?? '' }}</div>
                                    </td>
                                    <td class="small">
                                        <div class="fw-semibold">{{ $appointment->service->name }}</div>
                                        <div class="text-muted mt-1">{{ $appointment->reason }}</div>
                                    </td>
                                    <td style="min-width: 260px;">
                                        <form method="POST" action="{{ route('doctor.appointments.status', $appointment) }}" class="d-flex flex-column gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <div class="d-flex gap-2">
                                                <select name="status" class="form-select form-select-sm">
                                                    @foreach (['pending', 'confirmed', 'completed', 'rescheduled', 'cancelled'] as $st)
                                                        <option value="{{ $st }}" @selected($appointment->status === $st)>{{ ucfirst($st) }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                            </div>
                                            <input
                                                type="text"
                                                name="notes"
                                                value="{{ $appointment->notes }}"
                                                class="form-control form-control-sm"
                                                placeholder="Clinical / visit notes..."
                                            >
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection