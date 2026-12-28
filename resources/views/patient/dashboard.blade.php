<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patient Portal | JCRC Lubowa Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #b9a7a7;
            --jcrc-blue: #1a73e8;
            --jcrc-teal: #0ea5a4;
            --jcrc-bg: #bbb8b8;
            --jcrc-border: #e5ecf4;
        }

        body {
            background-color: var(--jcrc-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #04505a;
        }

        .sidebar {
            width: 265px;
            min-height: 100vh;
            background: #161010;
            border-right: 1px solid var(--jcrc-border);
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

        .welcome-banner {
            background: linear-gradient(120deg, rgba(13, 59, 102, 0.92), rgba(26, 115, 232, 0.85)),
                        url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            border-radius: 1rem;
            color: #ffffff;
        }

        .portal-card {
            background: #ebe0e0;
            border: 1px solid var(--jcrc-border);
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(13, 59, 102, 0.04);
        }

        .slot-item.selected-row {
            background-color: #e2d2d3 !important;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .table thead th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
@php
    $authUser = $user ?? Auth::user();
    $appointments = $appointments ?? collect();
    $slots = $availableSlots ?? ($slots ?? collect());
    $services = $services ?? collect();
    $notifications = $notifications ?? collect();

    $totalBookings = $appointments->count();
    $upcomingCollection = $appointments->whereIn('status', ['pending', 'confirmed', 'rescheduled']);
    $upcomingBookings = $appointments->whereIn('status', ['pending', 'confirmed'])->count();
    $completedBookings = $appointments->where('status', 'completed')->count();
    $unreadNotifications = $notifications->where('is_read', false)->count();

    $nextAppointment = $upcomingCollection
        ->sortBy(fn ($a) => ($a->appointment_date ?? '') . ' ' . ($a->start_time ?? ''))
        ->first();
@endphp

<div class="d-flex">
    {{-- Desktop Sidebar --}}
    <aside class="sidebar d-none d-lg-flex flex-column justify-content-between p-3 sticky-top">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom">
                <i class="bi bi-hospital fs-4 text-primary"></i>
                <div>
                    <div class="fw-bold" style="color: var(--jcrc-navy); line-height: 1.1;">JCRC Lubowa</div>
                    <small class="text-muted">Patient Portal</small>
                </div>
            </div>

            <div class="p-3 rounded-3 bg-light border mb-3">
                <div class="fw-semibold text-truncate">{{ $authUser->name ?? 'Patient' }}</div>
                <div class="small text-muted text-truncate">{{ $authUser->email ?? '' }}</div>
                @if (!empty($authUser->patientProfile?->patient_number))
                    <div class="mt-1">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                            {{ $authUser->patientProfile->patient_number }}
                        </span>
                    </div>
                @endif
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Log Out
                        </button>
                    </form>
                @endif
            </div>

            <nav class="d-flex flex-column gap-1">
                <a href="{{ Route::has('patient.dashboard') ? route('patient.dashboard') : '#top' }}" class="nav-link-item active">
                    <i class="bi bi-house-door"></i> Home
                </a>
                <a href="#book-session" class="nav-link-item">
                    <i class="bi bi-calendar-plus"></i> Book Session
                </a>
                <a href="#my-bookings" class="nav-link-item">
                    <i class="bi bi-journal-check"></i> My Bookings
                </a>
                <a href="#updates-panel" class="nav-link-item d-flex justify-content-between">
                    <span><i class="bi bi-bell me-2"></i>Updates</span>
                    @if ($unreadNotifications > 0)
                        <span class="badge rounded-pill bg-primary">{{ $unreadNotifications }}</span>
                    @endif
                </a>
                @if (Route::has('patient.profile.edit'))
                    <a href="{{ route('patient.profile.edit') }}" class="nav-link-item">
                        <i class="bi bi-person-gear"></i> Profile &amp; Settings
                    </a>
                @endif
            </nav>
        </div>

        <div class="small text-muted px-2 pt-3 border-top">
            <div><i class="bi bi-calendar3 me-1"></i> {{ now('Africa/Kampala')->format('Y-m-d') }}</div>
            <div>Plot 101 Off Entebbe Rd, Lubowa</div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div id="top" class="flex-grow-1 min-vh-100 d-flex flex-column">
        {{-- Mobile Topbar --}}
        <nav class="navbar navbar-light bg-white border-bottom d-lg-none px-3">
            <span class="navbar-brand fw-bold mb-0" style="color: var(--jcrc-navy);">
                <i class="bi bi-hospital text-primary me-1"></i> JCRC Lubowa
            </span>
            <div class="d-flex gap-2">
                @if (Route::has('patient.profile.edit'))
                    <a href="{{ route('patient.profile.edit') }}" class="btn btn-outline-primary btn-sm">Profile</a>
                @endif
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                    </form>
                @endif
            </div>
        </nav>

        <main class="container-fluid p-4">
            {{-- Alerts & Validation Errors --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please check your input:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Welcome Banner + Quick Search --}}
            <div class="welcome-banner p-4 p-md-5 mb-4 shadow-sm">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge bg-light text-dark fw-semibold">Welcome back</span>
                            <span class="badge bg-dark bg-opacity-25">JCRC Lubowa Outpatient Scheduling</span>
                        </div>
                        <h2 class="fw-bold mb-2">{{ $authUser->name ?? 'Patient' }}</h2>
                        <p class="mb-0 text-light opacity-75">
                            Browse open clinic sessions, select your preferred slot, fill in the booking table with your visit reason, and track your appointments.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="bg-white text-dark p-3 rounded-3 shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="slotFilterInput" class="form-label small fw-semibold mb-0">
                                    Find an Available Session
                                </label>
                                <a href="#book-session" class="small text-decoration-none fw-semibold">Jump to table &darr;</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input type="text" id="slotFilterInput" class="form-control"
                                       value="{{ $slotSearch ?? '' }}"
                                       placeholder="Search service, doctor, or date...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Summary Cards --}}
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Total Appointments</div>
                            <div class="fs-2 fw-bold" style="color: var(--jcrc-navy);">{{ $totalBookings }}</div>
                            <small class="text-muted">All recorded bookings</small>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-calendar2-week"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Upcoming / Active</div>
                            <div class="fs-2 fw-bold text-info">{{ $upcomingBookings }}</div>
                            <small class="text-muted">Pending &amp; confirmed visits</small>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Completed Visits</div>
                            <div class="fs-2 fw-bold text-success">{{ $completedBookings }}</div>
                            <small class="text-muted">Attended consultations</small>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Next Scheduled Visit Spotlight --}}
            @if ($nextAppointment)
                @php
                    $nextBadge = match ($nextAppointment->status) {
                        'confirmed'   => 'bg-success',
                        'pending'     => 'bg-warning text-dark',
                        'rescheduled' => 'bg-info text-dark',
                        default       => 'bg-secondary',
                    };
                @endphp
                <div class="portal-card p-4 mb-4 border-start border-4 border-primary">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-8">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">Next Scheduled Visit</span>
                                <span class="badge {{ $nextBadge }} text-uppercase">{{ $nextAppointment->status }}</span>
                                <span class="small fw-semibold text-muted">{{ $nextAppointment->appointment_code ?? ('APT-' . $nextAppointment->id) }}</span>
                            </div>
                            <h5 class="fw-bold mb-1" style="color: var(--jcrc-navy);">
                                {{ $nextAppointment->service->name ?? 'Clinic Consultation' }}
                                <span class="fw-normal text-muted fs-6">with {{ $nextAppointment->staff->name ?? 'Assigned Clinician' }}</span>
                            </h5>
                            <div class="small text-muted">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ \Carbon\Carbon::parse($nextAppointment->appointment_date)->format('D, d M Y') }}
                                @if ($nextAppointment->start_time)
                                    <span class="ms-2"><i class="bi bi-clock me-1"></i>{{ substr((string) $nextAppointment->start_time, 0, 5) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="#my-bookings" class="btn btn-outline-primary btn-sm fw-semibold">
                                <i class="bi bi-eye me-1"></i> View Booking Details
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Available Clinic Slots & Booking Table Section --}}
            <section id="book-session" class="portal-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 pb-3 border-bottom gap-3">
                    <div>
                        <h5 class="fw-bold mb-1" style="color: var(--jcrc-navy);">Available Clinic Sessions</h5>
                        <small class="text-muted">
                            Showing <strong id="visibleSlotCount">{{ $slots->count() }}</strong> open {{ Str::plural('session', $slots->count()) }} &middot; Select a session row and complete the booking table below
                        </small>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($services->isNotEmpty())
                            @php $selectedServiceId = (string) ($serviceFilter ?? ''); @endphp
                            <select id="serviceFilterSelect" class="form-select form-select-sm" style="min-width: 215px;">
                                <option value="">All Services ({{ $services->count() }})</option>
                                @foreach ($services as $service)
                                    @php $isSelectedService = $selectedServiceId === (string) $service->id; @endphp
                                    <option value="{{ strtolower($service->name) }}" {{ $isSelectedService ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        <button type="button" id="resetSlotFiltersBtn" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </button>
                    </div>
                </div>

                @if ($slots->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                        <div class="fw-semibold">No open appointment slots are currently listed.</div>
                        <small>Please check back later or contact the JCRC Lubowa reception desk for assistance.</small>
                    </div>
                @else
                    @php
                        $firstOpenSlot = $slots->first(fn ($s) => (bool) ($s->is_available ?? true) && max(0, (int) ($s->max_patients ?? 0) - (int) ($s->booked_count ?? 0)) > 0);
                        $activeSlot = $slots->firstWhere('id', old('slot_id')) ?? $firstOpenSlot;
                        $activeTime = $activeSlot
                            ? (\Carbon\Carbon::parse($activeSlot->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($activeSlot->end_time)->format('H:i'))
                            : '';
                        $activeSchedule = $activeSlot
                            ? (\Carbon\Carbon::parse($activeSlot->slot_date)->format('D, d M Y') . ' (' . $activeTime . ')')
                            : 'No open session selected';
                    @endphp

                    {{-- Selectable Sessions Table --}}
                    <div class="table-responsive mb-4">
                        <table class="table table-hover align-middle mb-0" id="availableSlotsTable">
                            <thead>
                                <tr>
                                    <th style="width: 65px;">Pick</th>
                                    <th>Service</th>
                                    <th>Clinician</th>
                                    <th>Date &amp; Time</th>
                                    <th>Seats</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($slots as $slot)
                                    @php
                                        $remaining = max(0, (int) ($slot->max_patients ?? 0) - (int) ($slot->booked_count ?? 0));
                                        $isOpen = (bool) ($slot->is_available ?? true) && $remaining > 0;
                                        $isLowSeats = $isOpen && $remaining <= 2;
                                        $serviceName = $slot->service->name ?? 'General Clinic Service';
                                        $doctorName = $slot->staff->name ?? 'Assigned Clinician';
                                        $formattedDate = \Carbon\Carbon::parse($slot->slot_date)->format('D, d M Y');
                                        $timeWindow = \Carbon\Carbon::parse($slot->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($slot->end_time)->format('H:i');
                                        $searchText = strtolower($serviceName . ' ' . $doctorName . ' ' . $formattedDate . ' ' . ($slot->slot_date ?? ''));
                                        $isChecked = $activeSlot && ((string) $activeSlot->id === (string) $slot->id);
                                    @endphp
                                    <tr class="slot-item {{ $isOpen ? '' : 'table-light text-muted' }} {{ $isChecked ? 'selected-row' : '' }}"
                                        data-search="{{ $searchText }}"
                                        data-service="{{ strtolower($serviceName) }}">
                                        <td>
                                            <input type="radio"
                                                   name="selected_slot_radio"
                                                   class="form-check-input slot-radio-picker"
                                                   value="{{ $slot->id }}"
                                                   data-service="{{ $serviceName }}"
                                                   data-doctor="{{ $doctorName }}"
                                                   data-schedule="{{ $formattedDate }} ({{ $timeWindow }})"
                                                   {{ $isChecked ? 'checked' : '' }}
                                                   {{ $isOpen ? '' : 'disabled' }}>
                                        </td>
                                        <td>
                                            <div class="fw-semibold" style="color: var(--jcrc-navy);">{{ $serviceName }}</div>
                                            @if (!empty($slot->service?->duration_minutes))
                                                <small class="text-muted">~{{ $slot->service->duration_minutes }} mins</small>
                                            @endif
                                        </td>
                                        <td>{{ $doctorName }}</td>
                                        <td class="text-nowrap">
                                            <div class="fw-medium">{{ $formattedDate }}</div>
                                            <small class="text-muted">{{ $timeWindow }}</small>
                                        </td>
                                        <td>
                                            @if (!$isOpen)
                                                <span class="badge bg-secondary rounded-pill">Full</span>
                                            @elseif ($isLowSeats)
                                                <span class="badge bg-warning text-dark rounded-pill">{{ $remaining }} {{ Str::plural('spot', $remaining) }} left</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">{{ $remaining }} open</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div id="noMatchingSlotsMessage" class="text-center py-3 text-muted d-none mb-3">
                        <i class="bi bi-search fs-5 d-block mb-1"></i>
                        No sessions match your current filter. Try clearing your search or service filter.
                    </div>

                    {{-- Booking Form Table --}}
                    @if (Route::has('patient.appointments.book'))
                        <form method="POST" action="{{ route('patient.appointments.book') }}" id="tableBookingForm">
                            @csrf
                            <input type="hidden" name="slot_id" id="bookingSlotIdInput" value="{{ old('slot_id', $activeSlot?->id) }}">

                            <div class="border rounded-3 overflow-hidden" style="background: #f8fbff; border-color: #dbe6f2 !important;">
                                <div class="px-3 py-2 bg-white border-bottom d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold small text-uppercase" style="color: var(--jcrc-navy);">
                                        <i class="bi bi-table me-1 text-primary"></i> Appointment Booking Table
                                    </span>
                                    <span class="badge bg-primary-subtle text-primary" id="selectedSlotBadge">
                                        {{ $activeSlot?->service->name ?? 'Select Session' }}
                                    </span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0 bg-white">
                                        <tbody>
                                            <tr>
                                                <th class="bg-light" style="width: 210px;">Patient Name</th>
                                                <td>{{ $authUser->name ?? 'Patient' }}</td>
                                                <th class="bg-light" style="width: 180px;">Selected Service</th>
                                                <td id="summaryServiceName" class="fw-semibold">{{ $activeSlot?->service->name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Clinician</th>
                                                <td id="summaryDoctorName">{{ $activeSlot?->staff->name ?? '—' }}</td>
                                                <th class="bg-light">Date &amp; Time</th>
                                                <td id="summarySchedule">{{ $activeSchedule }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">
                                                    <label for="bookingReasonInput" class="mb-0">Reason for Visit <span class="text-danger">*</span></label>
                                                </th>
                                                <td colspan="3">
                                                    <input type="text"
                                                           id="bookingReasonInput"
                                                           name="reason"
                                                           class="form-control form-control-sm"
                                                           value="{{ old('reason') }}"
                                                           placeholder="Enter reason for appointment (e.g., routine checkup, lab results, follow-up)"
                                                           maxlength="500"
                                                           required>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="px-3 py-2 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <small class="text-muted">Select a row/radio above to change the session, then fill in your reason and submit.</small>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm px-4 fw-semibold"
                                            {{ $activeSlot ? '' : 'disabled' }}>
                                        <i class="bi bi-calendar2-check me-1"></i> Book Appointment
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                @endif
            </section>

            {{-- Lower Section: My Bookings + Recent Notifications --}}
            <div class="row g-4">
                <div class="col-xl-8">
                    <section id="my-bookings" class="portal-card p-4 h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-0" style="color: var(--jcrc-navy);">My Bookings</h5>
                                <small class="text-muted">Your scheduled, completed, and cancelled appointments</small>
                            </div>
                            <select id="bookingStatusFilter" class="form-select form-select-sm" style="width: 175px;">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="rescheduled">Rescheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="bookingsTable">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Service &amp; Reason</th>
                                        <th>Clinician</th>
                                        <th>Date &amp; Time</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($appointments as $appt)
                                        @php
                                            $badgeClass = match ($appt->status) {
                                                'confirmed'   => 'bg-success',
                                                'pending'     => 'bg-warning text-dark',
                                                'completed'   => 'bg-primary',
                                                'rescheduled' => 'bg-info text-dark',
                                                'cancelled'   => 'bg-danger',
                                                default       => 'bg-secondary',
                                            };
                                            $canCancel = in_array($appt->status, ['pending', 'confirmed', 'rescheduled'], true);
                                        @endphp
                                        <tr class="booking-row" data-status="{{ strtolower($appt->status) }}">
                                            <td class="fw-semibold text-nowrap">{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $appt->service->name ?? 'Clinic Service' }}</div>
                                                @if (!empty($appt->reason))
                                                    <small class="text-muted d-block text-truncate" style="max-width: 220px;" title="{{ $appt->reason }}">
                                                        {{ $appt->reason }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>{{ $appt->staff->name ?? 'Clinician' }}</td>
                                            <td class="text-nowrap">
                                                <div>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}</div>
                                                <small class="text-muted">
                                                    {{ $appt->start_time ? substr((string) $appt->start_time, 0, 5) : '' }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }} text-uppercase">
                                                    {{ $appt->status }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                @if ($canCancel && Route::has('patient.appointments.cancel'))
                                                    <button type="button"
                                                            class="btn btn-outline-danger btn-sm"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#cancelAppointmentModal"
                                                            data-cancel-url="{{ route('patient.appointments.cancel', $appt) }}"
                                                            data-appt-code="{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}"
                                                            data-service-name="{{ $appt->service->name ?? 'Clinic Service' }}">
                                                        Cancel
                                                    </button>
                                                @else
                                                    <span class="text-muted small">&mdash;</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                You have no appointments yet. Choose a session above to book.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>

                <div class="col-xl-4">
                    <section id="updates-panel" class="portal-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold mb-0" style="color: var(--jcrc-navy);">Recent Updates</h5>
                                <small class="text-muted">Booking &amp; status alerts</small>
                            </div>
                            @if ($unreadNotifications > 0)
                                <span class="badge bg-primary">{{ $unreadNotifications }} new</span>
                            @endif
                        </div>

                        <div class="d-flex flex-column gap-2" style="max-height: 380px; overflow-y: auto;">
                            @forelse ($notifications as $note)
                                <div class="p-3 rounded-3 border {{ empty($note->is_read) ? 'bg-primary bg-opacity-10 border-primary-subtle' : 'bg-light' }}">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <span class="fw-semibold small" style="color: var(--jcrc-navy);">
                                            {{ $note->title ?? 'Appointment Update' }}
                                        </span>
                                        <small class="text-muted text-nowrap">
                                            {{ optional($note->created_at)->timezone('Africa/Kampala')->format('d M H:i') }}
                                        </small>
                                    </div>
                                    <div class="small text-muted">{{ $note->message ?? '' }}</div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-bell-slash fs-4 d-block mb-1"></i>
                                    No recent notifications yet.
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- Booking Confirmed Modal --}}
@if (session('booked_code'))
<div class="modal fade" id="bookingSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="mx-auto mb-3 rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                     style="width: 64px; height: 64px; font-size: 2rem;">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h4 class="fw-bold mb-2" style="color: var(--jcrc-navy);">Booking Successful!</h4>
                <p class="text-muted mb-2">Your appointment request has been submitted.</p>
                <div class="p-3 bg-light rounded-3 mb-4">
                    <div class="small text-muted">Appointment Reference</div>
                    <div class="fs-5 fw-bold text-primary">{{ session('booked_code') }}</div>
                </div>
                <button type="button" class="btn btn-primary px-4 fw-semibold" data-bs-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Cancel Appointment Confirmation Modal --}}
<div class="modal fade" id="cancelAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--jcrc-navy);">Are you sure?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelAppointmentForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p class="mb-2">You want to cancel this appointment?</p>
                    <div class="p-3 rounded-3 bg-light small">
                        <div><strong>Reference:</strong> <span id="modalApptCode"></span></div>
                        <div><strong>Service:</strong> <span id="modalServiceName"></span></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">No</button>
                    <button type="submit" class="btn btn-danger px-4 fw-semibold">Yes, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const slotFilterInput = document.getElementById('slotFilterInput');
    const serviceFilterSelect = document.getElementById('serviceFilterSelect');
    const resetSlotFiltersBtn = document.getElementById('resetSlotFiltersBtn');
    const visibleSlotCountEl = document.getElementById('visibleSlotCount');
    const noMatchingSlotsMessage = document.getElementById('noMatchingSlotsMessage');

    function filterSlots() {
        const term = (slotFilterInput?.value || '').trim().toLowerCase();
        const selectedService = (serviceFilterSelect?.value || '').trim().toLowerCase();
        const rows = Array.from(document.querySelectorAll('.slot-item'));
        let shown = 0;

        rows.forEach(row => {
            const text = row.getAttribute('data-search') || '';
            const service = row.getAttribute('data-service') || '';
            const matchesText = !term || text.includes(term);
            const matchesService = !selectedService || service === selectedService;
            const visible = matchesText && matchesService;

            row.style.display = visible ? '' : 'none';
            if (visible) shown++;
        });

        if (visibleSlotCountEl) visibleSlotCountEl.textContent = shown;
        if (noMatchingSlotsMessage && rows.length > 0) {
            noMatchingSlotsMessage.classList.toggle('d-none', shown > 0);
        }
    }

    slotFilterInput?.addEventListener('input', filterSlots);
    serviceFilterSelect?.addEventListener('change', filterSlots);
    resetSlotFiltersBtn?.addEventListener('click', function () {
        if (slotFilterInput) slotFilterInput.value = '';
        if (serviceFilterSelect) serviceFilterSelect.value = '';
        filterSlots();
    });

    if ((slotFilterInput?.value || '') !== '' || (serviceFilterSelect?.value || '') !== '') {
        filterSlots();
    }

    const slotSlotIdInput = document.getElementById('bookingSlotIdInput');
    const summaryServiceName = document.getElementById('summaryServiceName');
    const summaryDoctorName = document.getElementById('summaryDoctorName');
    const summarySchedule = document.getElementById('summarySchedule');
    const selectedSlotBadge = document.getElementById('selectedSlotBadge');

    document.querySelectorAll('.slot-radio-picker').forEach(radio => {
        radio.addEventListener('change', function () {
            if (!this.checked) return;

            document.querySelectorAll('.slot-item').forEach(r => r.classList.remove('selected-row'));
            this.closest('.slot-item')?.classList.add('selected-row');

            const service = this.getAttribute('data-service') || 'Clinic Service';
            const doctor = this.getAttribute('data-doctor') || 'Assigned Clinician';
            const schedule = this.getAttribute('data-schedule') || '';

            if (slotSlotIdInput) slotSlotIdInput.value = this.value;
            if (summaryServiceName) summaryServiceName.textContent = service;
            if (summaryDoctorName) summaryDoctorName.textContent = doctor;
            if (summarySchedule) summarySchedule.textContent = schedule;
            if (selectedSlotBadge) selectedSlotBadge.textContent = service;
        });
    });

    document.querySelectorAll('.slot-item').forEach(row => {
        row.addEventListener('click', function (e) {
            if (e.target.tagName === 'INPUT') return;
            const radio = this.querySelector('.slot-radio-picker:not(:disabled)');
            if (radio) {
                radio.checked = true;
                radio.dispatchEvent(new Event('change'));
            }
        });
    });

    const bookingStatusFilter = document.getElementById('bookingStatusFilter');
    bookingStatusFilter?.addEventListener('change', function () {
        const chosen = (this.value || '').trim().toLowerCase();
        document.querySelectorAll('.booking-row').forEach(row => {
            const rowStatus = row.getAttribute('data-status') || '';
            row.style.display = (!chosen || rowStatus === chosen) ? '' : 'none';
        });
    });

    const cancelModalEl = document.getElementById('cancelAppointmentModal');
    if (cancelModalEl) {
        cancelModalEl.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            document.getElementById('cancelAppointmentForm').setAttribute('action', button.getAttribute('data-cancel-url'));
            document.getElementById('modalApptCode').textContent = button.getAttribute('data-appt-code');
            document.getElementById('modalServiceName').textContent = button.getAttribute('data-service-name');
        });
    }

    const successModalEl = document.getElementById('bookingSuccessModal');
    if (successModalEl) {
        new bootstrap.Modal(successModalEl).show();
    }
</script>
</body>
</html>