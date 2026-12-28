<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff &amp; Admin Portal | JCRC Lubowa Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
            --jcrc-blue: #1a73e8;
            --jcrc-teal: #0ea5a4;
            --jcrc-bg: #f3f6fa;
            --jcrc-border: #e3ebf3;
        }

        body {
            background-color: var(--jcrc-bg);
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .sidebar {
            width: 265px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid var(--jcrc-border);
        }

        .nav-pill-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.62rem 0.85rem;
            border-radius: 0.6rem;
            color: #475569;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .nav-pill-link:hover,
        .nav-pill-link.active {
            background: rgba(13, 59, 102, 0.08);
            color: var(--jcrc-navy);
            font-weight: 600;
        }

        .hero-strip {
            background: linear-gradient(125deg, #0d3b66 0%, #155fa0 58%, #0ea5a4 100%);
            color: #ffffff;
            border-radius: 1rem;
        }

        .dash-card {
            background: #ffffff;
            border: 1px solid var(--jcrc-border);
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(13, 59, 102, 0.04);
        }

        .kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .table thead th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom-width: 1px;
        }

        .audit-feed {
            max-height: 360px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
@php
    $authUser = $user ?? Auth::user();
    $stats = $stats ?? [
        'total'     => ($appointments ?? collect())->count(),
        'pending'   => ($appointments ?? collect())->where('status', 'pending')->count(),
        'confirmed' => ($appointments ?? collect())->where('status', 'confirmed')->count(),
        'completed' => ($appointments ?? collect())->where('status', 'completed')->count(),
    ];
    $statusBreakdown = $statusBreakdown ?? [
        'pending'     => $stats['pending'] ?? 0,
        'confirmed'   => $stats['confirmed'] ?? 0,
        'completed'   => $stats['completed'] ?? 0,
        'cancelled'   => ($appointments ?? collect())->where('status', 'cancelled')->count(),
        'rescheduled' => ($appointments ?? collect())->where('status', 'rescheduled')->count(),
    ];
    $attendanceRate = $attendanceRate ?? 100;
    $growthPercent = $growthPercent ?? 0;
    $trendLabels = $trendLabels ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    $trendSeries = $trendSeries ?? [0, 0, 0, 0, 0, 0, 0];
    $priorSeries = $priorSeries ?? [0, 0, 0, 0, 0, 0, 0];
    $serviceStats = $serviceStats ?? [];
    $appointments = $appointments ?? collect();
    $slots = $slots ?? collect();
    $services = $services ?? collect();
    $doctors = $doctors ?? collect();
    $logs = $logs ?? collect();
    $search = $search ?? '';
    $statusFilter = $statusFilter ?? '';
@endphp

<div class="d-flex">
    {{-- Sidebar --}}
    <aside class="sidebar d-none d-lg-flex flex-column justify-content-between p-3 sticky-top">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom">
                <i class="bi bi-hospital-fill fs-4 text-primary"></i>
                <div>
                    <div class="fw-bold" style="color: var(--jcrc-navy); line-height: 1.1;">JCRC Lubowa</div>
                    <small class="text-muted">Clinical Command Portal</small>
                </div>
            </div>

            <div class="p-3 rounded-3 bg-light border mb-3">
                <div class="fw-semibold text-truncate">{{ $authUser->name ?? 'Staff Member' }}</div>
                <div class="small text-muted text-truncate mb-2">{{ $authUser->email ?? '' }}</div>
                <span class="badge bg-primary text-uppercase">{{ $authUser->role ?? 'staff' }}</span>

                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Log Out
                        </button>
                    </form>
                @endif
            </div>

            <nav class="d-flex flex-column gap-1">
                <a href="{{ Route::has('staff.dashboard') ? route('staff.dashboard') : '#overview' }}" class="nav-pill-link active">
                    <i class="bi bi-speedometer2"></i> Schedule Overview
                </a>
                <a href="#appointments-queue" class="nav-pill-link">
                    <i class="bi bi-calendar2-check"></i> Appointments Queue
                </a>
                <a href="#clinic-slots" class="nav-pill-link">
                    <i class="bi bi-clock-history"></i> Clinic Slots
                </a>
                <a href="#audit-activity" class="nav-pill-link">
                    <i class="bi bi-journal-text"></i> Audit Log
                </a>
                @if (Route::has('staff.profile.edit'))
                    <a href="{{ route('staff.profile.edit') }}" class="nav-pill-link">
                        <i class="bi bi-person-gear"></i> Profile Settings
                    </a>
                @endif
                @if (Route::has('staff.appointments.print'))
                    <a href="{{ route('staff.appointments.print') }}" target="_blank" class="nav-pill-link">
                        <i class="bi bi-printer"></i> Print Report
                    </a>
                @endif
                @if (Route::has('staff.appointments.export'))
                    <a href="{{ route('staff.appointments.export', request()->query()) }}" class="nav-pill-link">
                        <i class="bi bi-filetype-csv"></i> Export CSV
                    </a>
                @endif
                @if (Route::has('home'))
                    <a href="{{ route('home') }}" class="nav-pill-link">
                        <i class="bi bi-globe2"></i> Public Home
                    </a>
                @endif
            </nav>
        </div>

        <div class="small text-muted px-2 pt-3 border-top">
            <div><i class="bi bi-calendar3 me-1"></i> {{ now('Africa/Kampala')->format('Y-m-d H:i') }} EAT</div>
            <div>Plot 101 Off Entebbe Rd, Lubowa</div>
        </div>
    </aside>

    {{-- Main Area --}}
    <div class="flex-grow-1 min-vh-100 d-flex flex-column">
        {{-- Mobile Header --}}
        <nav class="navbar navbar-light bg-white border-bottom d-lg-none px-3">
            <span class="navbar-brand fw-bold mb-0" style="color: var(--jcrc-navy);">
                <i class="bi bi-hospital-fill text-primary me-1"></i> JCRC Lubowa
            </span>
            <div class="d-flex gap-2">
                @if (Route::has('staff.profile.edit'))
                    <a href="{{ route('staff.profile.edit') }}" class="btn btn-outline-primary btn-sm">Profile</a>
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
            {{-- Flash & Error Alerts --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please review the following:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Command Banner --}}
            <div id="overview" class="hero-strip p-4 mb-4 shadow-sm">
                <div class="row align-items-center g-3">
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge bg-white text-dark fw-semibold">JCRC Lubowa Clinical Operations</span>
                            <span class="badge bg-dark bg-opacity-25">
                                Attendance Rate: {{ $attendanceRate }}%
                            </span>
                            <span class="badge bg-dark bg-opacity-25">
                                7-Day Trend: {{ $growthPercent >= 0 ? '+' : '' }}{{ $growthPercent }}%
                            </span>
                        </div>
                        <h3 class="fw-bold mb-1">Appointment Management</h3>
                        <p class="mb-0 text-white text-opacity-75">
                            Coordinate clinician schedules, confirm or reschedule patient bookings, manage clinic slots, and export daily reports.
                        </p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#createSlotModal">
                            <i class="bi bi-plus-circle me-1"></i> New Clinic Slot
                        </button>
                        @if (($authUser->role ?? '') === 'admin')
                            <button type="button" class="btn btn-outline-light fw-semibold" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                                <i class="bi bi-shield-plus me-1"></i> Add Admin
                            </button>
                        @endif
                        @if (Route::has('staff.appointments.export'))
                            <a href="{{ route('staff.appointments.export', request()->query()) }}" class="btn btn-outline-light">
                                <i class="bi bi-download me-1"></i> CSV
                            </a>
                        @endif
                        @if (Route::has('staff.appointments.print'))
                            <a href="{{ route('staff.appointments.print') }}" target="_blank" class="btn btn-outline-light">
                                <i class="bi bi-printer me-1"></i> Print
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 4 KPI Stat Cards --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="dash-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Total Appointments</div>
                            <div class="fs-2 fw-bold" style="color: var(--jcrc-navy);">{{ $stats['total'] ?? 0 }}</div>
                            <small class="text-muted">All recorded visits</small>
                        </div>
                        <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-calendar2-week"></i>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="dash-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Pending Review</div>
                            <div class="fs-2 fw-bold text-warning">{{ $stats['pending'] ?? 0 }}</div>
                            <small class="text-muted">Awaiting confirmation</small>
                        </div>
                        <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="dash-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Confirmed</div>
                            <div class="fs-2 fw-bold text-success">{{ $stats['confirmed'] ?? 0 }}</div>
                            <small class="text-muted">Scheduled &amp; notified</small>
                        </div>
                        <div class="kpi-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="dash-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Completed</div>
                            <div class="fs-2 fw-bold" style="color: var(--jcrc-teal);">{{ $stats['completed'] ?? 0 }}</div>
                            <small class="text-muted">Attendance {{ $attendanceRate }}%</small>
                        </div>
                        <div class="kpi-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Analytics Row: 7-Day Trend + Status & Service Breakdown --}}
            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="dash-card p-4 h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--jcrc-navy);">7-Day Booking Volume Trend</h6>
                                <small class="text-muted">Current 7 days vs. prior 7 days</small>
                            </div>
                            <span class="badge {{ $growthPercent >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fs-6">
                                {{ $growthPercent >= 0 ? '+' : '' }}{{ $growthPercent }}% vs prior week
                            </span>
                        </div>
                        <div style="height: 250px;">
                            <canvas id="bookingTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="dash-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1" style="color: var(--jcrc-navy);">Status &amp; Service Mix</h6>
                            <small class="text-muted d-block mb-3">Current workflow distribution</small>

                            <div class="d-flex flex-column gap-2 mb-4">
                                <div class="d-flex justify-content-between small">
                                    <span>Pending</span>
                                    <strong class="text-warning">{{ $statusBreakdown['pending'] ?? 0 }}</strong>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span>Confirmed</span>
                                    <strong class="text-success">{{ $statusBreakdown['confirmed'] ?? 0 }}</strong>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span>Completed</span>
                                    <strong class="text-primary">{{ $statusBreakdown['completed'] ?? 0 }}</strong>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span>Rescheduled</span>
                                    <strong class="text-info">{{ $statusBreakdown['rescheduled'] ?? 0 }}</strong>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span>Cancelled</span>
                                    <strong class="text-danger">{{ $statusBreakdown['cancelled'] ?? 0 }}</strong>
                                </div>
                            </div>

                            <div class="border-top pt-3">
                                <div class="small fw-semibold text-muted mb-2">Top Clinic Services</div>
                                @forelse (array_slice($serviceStats, 0, 4) as $item)
                                    <div class="d-flex justify-content-between align-items-center small py-1">
                                        <span class="text-truncate pe-2">{{ $item['name'] }}</span>
                                        <span class="badge bg-light text-dark border">{{ $item['count'] }}</span>
                                    </div>
                                @empty
                                    <div class="small text-muted">No service statistics yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Appointments Management Table --}}
            <section id="appointments-queue" class="dash-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0" style="color: var(--jcrc-navy);">Patient Appointments Queue</h5>
                        <small class="text-muted">Update statuses, add clinical notes, or trigger patient confirmation calls</small>
                    </div>

                    <form method="GET" action="{{ Route::has('staff.dashboard') ? route('staff.dashboard') : url()->current() }}" class="d-flex flex-wrap gap-2">
                        <select name="status" class="form-select form-select-sm" style="width: 165px;">
                            <option value="">All Statuses</option>
                            @foreach (['pending', 'confirmed', 'completed', 'rescheduled', 'cancelled'] as $st)
                                <option value="{{ $st }}" @selected($statusFilter === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <div class="input-group input-group-sm" style="width: 240px;">
                            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search code, patient, doctor...">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        </div>
                        @if ($search !== '' || $statusFilter !== '')
                            <a href="{{ Route::has('staff.dashboard') ? route('staff.dashboard') : url()->current() }}" class="btn btn-outline-secondary btn-sm">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Patient</th>
                                <th>Service &amp; Clinician</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th class="text-end">Manage</th>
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
                                    <td class="fw-semibold text-nowrap">{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $appt->patient->name ?? 'Patient' }}</div>
                                        <small class="text-muted">
                                            {{ $appt->patient->phone ?? ($appt->patient->email ?? '') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $appt->service->name ?? 'Clinic Service' }}</div>
                                        <small class="text-muted">{{ $appt->staff->name ?? 'Unassigned' }}</small>
                                    </td>
                                    <td class="text-nowrap">
                                        <div>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}</div>
                                        <small class="text-muted">
                                            {{ $appt->start_time ? substr((string) $appt->start_time, 0, 5) : '' }}
                                            {{ $appt->end_time ? (' - ' . substr((string) $appt->end_time, 0, 5)) : '' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $badge }} text-uppercase">{{ $appt->status }}</span>
                                    </td>
                                    <td class="text-end">
                                        @if (Route::has('staff.appointments.status'))
                                            <button type="button"
                                                    class="btn btn-outline-primary btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#statusModal"
                                                    data-action="{{ route('staff.appointments.status', $appt) }}"
                                                    data-code="{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}"
                                                    data-patient="{{ $appt->patient->name ?? 'Patient' }}"
                                                    data-status="{{ $appt->status }}"
                                                    data-notes="{{ $appt->notes ?? '' }}">
                                                <i class="bi bi-pencil-square me-1"></i> Update
                                            </button>
                                        @else
                                            <span class="text-muted small">View only</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No appointments match the current filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Lower Grid: Clinic Slots + Recent Audit Log --}}
            <div class="row g-4">
                <div class="col-xl-7">
                    <section id="clinic-slots" class="dash-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold mb-0" style="color: var(--jcrc-navy);">Clinic Slots Capacity</h5>
                                <small class="text-muted">Open or pause scheduled sessions</small>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createSlotModal">
                                <i class="bi bi-plus me-1"></i> Add Slot
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>Clinician</th>
                                        <th>Date &amp; Time</th>
                                        <th>Capacity</th>
                                        <th class="text-end">State</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($slots as $slot)
                                        @php
                                            $booked = (int) ($slot->booked_count ?? 0);
                                            $max = (int) ($slot->max_patients ?? 0);
                                            $active = (bool) ($slot->is_available ?? false);
                                        @endphp
                                        <tr>
                                            <td class="fw-medium">{{ $slot->service->name ?? 'Service' }}</td>
                                            <td>{{ $slot->staff->name ?? 'Clinician' }}</td>
                                            <td class="text-nowrap">
                                                <div>{{ \Carbon\Carbon::parse($slot->slot_date)->format('d M Y') }}</div>
                                                <small class="text-muted">
                                                    {{ substr((string) $slot->start_time, 0, 5) }} - {{ substr((string) $slot->end_time, 0, 5) }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">{{ $booked }} / {{ $max }}</span>
                                            </td>
                                            <td class="text-end">
                                                @if (Route::has('staff.slots.toggle'))
                                                    <form method="POST" action="{{ route('staff.slots.toggle', $slot) }}" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm {{ $active ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                                            {{ $active ? 'Open' : 'Paused' }}
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="badge {{ $active ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $active ? 'Open' : 'Paused' }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No clinic slots created yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>

                <div class="col-xl-5">
                    <section id="audit-activity" class="dash-card p-4 h-100">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-0" style="color: var(--jcrc-navy);">Recent Audit Log</h5>
                            <small class="text-muted">Latest appointment actions &amp; status transitions</small>
                        </div>

                        <div class="audit-feed d-flex flex-column gap-2">
                            @forelse ($logs as $log)
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-semibold small text-uppercase text-primary">
                                            {{ str_replace('_', ' ', $log->action ?? 'update') }}
                                        </span>
                                        <small class="text-muted">
                                            {{ optional($log->created_at)->timezone('Africa/Kampala')->format('d M H:i') }}
                                        </small>
                                    </div>
                                    <div class="small text-dark">{{ $log->remarks ?? 'Appointment updated.' }}</div>
                                    @if ($log->old_status || $log->new_status)
                                        <div class="small text-muted mt-1">
                                            {{ $log->old_status ?? 'new' }} &rarr; <strong>{{ $log->new_status ?? '' }}</strong>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">No audit entries recorded yet.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- Update Appointment Status Modal --}}
@if (Route::has('staff.appointments.status'))
<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" style="color: var(--jcrc-navy);">Update Appointment Status</h5>
                    <small class="text-muted" id="statusModalMeta"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusUpdateForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">New Status</label>
                        <select name="status" id="statusSelect" class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="rescheduled">Rescheduled</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Clinical / Reception Remarks</label>
                        <textarea name="notes" id="statusNotes" rows="3" class="form-control" placeholder="Optional notes for audit log..."></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="placeVoiceCallCheck" name="place_voice_call">
                        <label class="form-check-label small" for="placeVoiceCallCheck">
                            Queue voice call confirmation if patient phone is available
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Create Slot Modal --}}
@if (Route::has('staff.slots.store'))
<div class="modal fade" id="createSlotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: var(--jcrc-navy);">Create Clinic Slot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('staff.slots.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Service</label>
                        <select name="service_id" class="form-select" required>
                            @foreach ($services as $srv)
                                <option value="{{ $srv->id }}">{{ $srv->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Clinician</label>
                        <select name="staff_id" class="form-select" required>
                            @foreach ($doctors as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Date</label>
                        <input type="date" name="slot_date" class="form-control" min="{{ now('Africa/Kampala')->toDateString() }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Start Time</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">End Time</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">Max Patients</label>
                        <input type="number" name="max_patients" class="form-control" min="1" max="50" value="10" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Create Slot</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Add Admin Modal --}}
@if (Route::has('staff.admins.store') && ($authUser->role ?? '') === 'admin')
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: var(--jcrc-navy);">Add or Promote Administrator</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('staff.admins.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">Password (optional if promoting existing user)</label>
                        <input type="password" name="password" class="form-control" minlength="8">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const statusModalEl = document.getElementById('statusModal');
    if (statusModalEl) {
        statusModalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('statusUpdateForm').setAttribute('action', btn.getAttribute('data-action'));
            document.getElementById('statusModalMeta').textContent =
                (btn.getAttribute('data-code') || '') + ' — ' + (btn.getAttribute('data-patient') || '');
            document.getElementById('statusSelect').value = btn.getAttribute('data-status') || 'pending';
            document.getElementById('statusNotes').value = btn.getAttribute('data-notes') || '';
        });
    }

    const trendCtx = document.getElementById('bookingTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($trendLabels),
                datasets: [
                    {
                        label: 'Current 7 Days',
                        data: @json($trendSeries),
                        borderColor: '#0d3b66',
                        backgroundColor: 'rgba(13, 59, 102, 0.12)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'Prior 7 Days',
                        data: @json($priorSeries),
                        borderColor: '#0ea5a4',
                        borderDash: [5, 5],
                        borderWidth: 2,
                        tension: 0.35,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }
</script>
</body>
</html>