<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patient Dashboard | JCRC Lubowa Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-blue: #0a4f8a;
            --jcrc-navy: #b9a7a7;
            --jcrc-border: #e5ecf4;
        }

        body {
            background-color: #f8fbff;
        }

        .text-jcrc {
            color: var(--jcrc-blue);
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

        .btn-jcrc,
        .btn-jcrc:hover,
        .btn-jcrc:active {
            background-color: var(--jcrc-blue) !important;
            border-color: var(--jcrc-blue) !important;
            color: #fff !important;
        }

        .btn-jcrc:hover {
            filter: brightness(0.88);
        }

        .portal-card {
            border: 0;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        section[id] {
            scroll-margin-top: 1rem;
        }
    </style>
</head>
<body>
@php
    $authUser = $user;
    $unreadNotifications = $notifications->where('is_read', false)->count();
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
    <div id="top" class="flex-grow-1 min-vh-100 d-flex flex-column" style="min-width: 0;">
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
        <div class="mb-4">
            <h2 class="fw-bold text-jcrc mb-0">Welcome, {{ $user->name }}</h2>
            <div class="text-muted">
                Patient Number:
                <a href="{{ route('patient.profile.edit') }}" class="badge bg-primary text-decoration-none" title="Open my profile">
                    {{ $user->patientProfile?->patient_number ?? 'Not assigned' }}
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
                @if (session('booked_code'))
                    Your appointment code is <strong>{{ session('booked_code') }}</strong>.
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">
                {{-- Search and book --}}
                <section id="book-session" class="card portal-card mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-jcrc mb-3">Search Slots &amp; Book</h5>

                        <form method="GET" action="{{ route('patient.dashboard') }}">
                            @if ($bookingSearch !== '')
                                <input type="hidden" name="booking_q" value="{{ $bookingSearch }}">
                            @endif
                            <label for="slotSearch" class="form-label small fw-semibold">Search Service, Doctor, or Date</label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="slotSearch" name="q" class="form-control" value="{{ $slotSearch }}"
                                       placeholder="e.g. HIV Care, Dr. Sarah, {{ now()->toDateString() }}">
                                <button type="submit" class="btn btn-outline-primary">Search</button>
                            </div>
                        </form>

                        @php $chosenService = $serviceFilter ? $services->firstWhere('id', (int) $serviceFilter) : null; @endphp
                        @if ($chosenService || $slotSearch !== '')
                            <div class="small text-muted mt-2">
                                Showing {{ $availableSlots->count() }} open {{ Str::plural('slot', $availableSlots->count()) }}
                                for <strong>{{ $slotSearch !== '' ? $slotSearch : $chosenService->name }}</strong>.
                                <a href="{{ route('patient.dashboard') }}">Show all</a>
                            </div>
                        @endif

                        <hr>

                        <form method="POST" action="{{ route('patient.appointments.book') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="slotSelect" class="form-label">Select Service &amp; Time Slot</label>
                                <select id="slotSelect" name="slot_id" class="form-select" required>
                                    <option value="">{{ $availableSlots->isEmpty() ? 'No open slots found' : '-- Choose an available slot --' }}</option>
                                    @foreach ($availableSlots as $slot)
                                        <option value="{{ $slot->id }}" @selected((string) old('slot_id') === (string) $slot->id)>
                                            {{ $slot->service->name ?? 'Clinic Service' }} | {{ $slot->staff->name ?? 'Clinician' }} | {{ \Carbon\Carbon::parse($slot->slot_date)->format('d M Y') }} {{ substr((string) $slot->start_time, 0, 5) }} ({{ $slot->max_patients - $slot->booked_count }} left)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="reasonInput" class="form-label">Reason for Visit</label>
                                <textarea id="reasonInput" name="reason" class="form-control" rows="3" maxlength="500" required
                                          placeholder="Briefly describe the reason for your appointment">{{ old('reason') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-jcrc w-100" @disabled($availableSlots->isEmpty())>Confirm Booking</button>
                        </form>
                    </div>
                </section>

                {{-- Notifications --}}
                <section id="updates-panel" class="card portal-card">
                    <div class="card-body">
                        <h5 class="fw-bold text-jcrc mb-3">Recent Notifications</h5>
                        @forelse ($notifications as $note)
                            <div class="small {{ $loop->last ? '' : 'border-bottom pb-2 mb-2' }}">
                                <div class="fw-semibold">{{ $note->title }}</div>
                                <div class="text-muted">{{ $note->message }}</div>
                                <small class="text-muted">{{ $note->created_at?->diffForHumans() }}</small>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">You have no notifications yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="col-lg-7">
                {{-- Appointments --}}
                <section id="my-bookings" class="card portal-card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h5 class="fw-bold text-jcrc mb-0">My Appointments</h5>
                            <form method="GET" action="{{ route('patient.dashboard') }}" class="d-flex gap-1">
                                @if ($slotSearch !== '')
                                    <input type="hidden" name="q" value="{{ $slotSearch }}">
                                @endif
                                @if ($chosenService)
                                    <input type="hidden" name="service_id" value="{{ $chosenService->id }}">
                                @endif
                                <input type="text" name="booking_q" class="form-control form-control-sm" value="{{ $bookingSearch }}"
                                       placeholder="Search code, service, status" aria-label="Search my appointments">
                                <button type="submit" class="btn btn-outline-primary btn-sm">Filter</button>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Code</th>
                                        <th>Service</th>
                                        <th>Date &amp; Time</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($appointments as $appt)
                                        @php
                                            $badge = match ($appt->status) {
                                                'confirmed'   => 'bg-success',
                                                'pending'     => 'bg-warning text-dark',
                                                'completed'   => 'bg-primary',
                                                'rescheduled' => 'bg-info text-dark',
                                                'cancelled'   => 'bg-danger',
                                                default       => 'bg-secondary',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="small fw-semibold text-nowrap">{{ $appt->appointment_code }}</td>
                                            <td class="small">
                                                <div class="fw-semibold">{{ $appt->service->name ?? 'Clinic Service' }}</div>
                                                <small class="text-muted">{{ $appt->staff->name ?? 'Clinician' }}</small>
                                            </td>
                                            <td class="small text-nowrap">
                                                <div>{{ $appt->appointment_date?->format('d M Y') }}</div>
                                                <span class="text-muted">{{ substr((string) $appt->start_time, 0, 5) }}</span>
                                            </td>
                                            <td><span class="badge {{ $badge }} text-uppercase">{{ $appt->status }}</span></td>
                                            <td>
                                                @if (in_array($appt->status, ['pending', 'confirmed', 'rescheduled'], true))
                                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#cancelModal"
                                                            data-url="{{ route('patient.appointments.cancel', $appt) }}"
                                                            data-code="{{ $appt->appointment_code }}"
                                                            data-service="{{ $appt->service->name ?? 'Clinic Service' }}">Cancel</button>
                                                @else
                                                    <span class="text-muted">&mdash;</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                @if ($bookingSearch !== '')
                                                    No appointments match "{{ $bookingSearch }}". <a href="{{ route('patient.dashboard') }}">Show all</a>
                                                @else
                                                    You have no appointments yet.
                                                @endif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    </div>
</div>

    {{-- Cancel confirmation --}}
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="" id="cancelForm" class="modal-content">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-jcrc" id="cancelModalTitle">Cancel this appointment?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <strong id="cancelCode"></strong><br>
                    <span id="cancelService" class="text-muted"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No, keep it</button>
                    <button type="submit" class="btn btn-danger">Yes, cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('cancelModal').addEventListener('show.bs.modal', function (event) {
            const data = event.relatedTarget.dataset;
            document.getElementById('cancelForm').action = data.url;
            document.getElementById('cancelCode').textContent = data.code;
            document.getElementById('cancelService').textContent = data.service;
        });
    </script>
</body>
</html>
