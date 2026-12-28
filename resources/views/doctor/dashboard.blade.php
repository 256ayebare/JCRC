<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinician Portal | JCRC Lubowa Appointments</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
            --jcrc-blue: #1a73e8;
            --jcrc-teal: #0ea5a4;
            --jcrc-bg: #f4f7fb;
            --jcrc-border: #e5ecf4;
        }

        body {
            background-color: var(--jcrc-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1f2937;
        }

        .sidebar {
            width: 265px;
            min-height: 100vh;
            background: #ffffff;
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

        .doctor-banner {
            background: linear-gradient(125deg, #0d3b66 0%, #155fa0 58%, #0ea5a4 100%);
            border-radius: 1rem;
            color: #ffffff;
        }

        .portal-card {
            background: #ffffff;
            border: 1px solid var(--jcrc-border);
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(13, 59, 102, 0.04);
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

    $totalAssigned = $appointments->count();
    $pendingCount = $appointments->where('status', 'pending')->count();
    $confirmedCount = $appointments->whereIn('status', ['confirmed', 'rescheduled'])->count();
    $completedCount = $appointments->where('status', 'completed')->count();
@endphp

<div class="d-flex">
    {{-- Desktop Sidebar --}}
    <aside class="sidebar d-none d-lg-flex flex-column justify-content-between p-3 sticky-top">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom">
                <i class="bi bi-hospital fs-4 text-primary"></i>
                <div>
                    <div class="fw-bold" style="color: var(--jcrc-navy); line-height: 1.1;">JCRC Lubowa</div>
                    <small class="text-muted">Clinician Portal</small>
                </div>
            </div>

            <div class="p-3 rounded-3 bg-light border mb-3">
                <div class="fw-semibold text-truncate">{{ $authUser->name ?? 'Clinician' }}</div>
                <div class="small text-muted text-truncate mb-2">{{ $authUser->email ?? '' }}</div>
                <span class="badge bg-info text-dark text-uppercase">{{ $authUser->role ?? 'doctor' }}</span>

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
                <a href="{{ Route::has('doctor.dashboard') ? route('doctor.dashboard') : '#top' }}" class="nav-link-item active">
                    <i class="bi bi-clipboard2-pulse"></i> My Schedule
                </a>
                <a href="#assigned-appointments" class="nav-link-item">
                    <i class="bi bi-calendar2-check"></i> Assigned Visits
                </a>
                @if (Route::has('staff.appointments.print'))
                    <a href="{{ route('staff.appointments.print') }}" target="_blank" class="nav-link-item">
                        <i class="bi bi-printer"></i> Print Schedule
                    </a>
                @endif
                @if (Route::has('home'))
                    <a href="{{ route('home') }}" class="nav-link-item">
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

    {{-- Main Content --}}
    <div id="top" class="flex-grow-1 min-vh-100 d-flex flex-column">
        {{-- Mobile Header --}}
        <nav class="navbar navbar-light bg-white border-bottom d-lg-none px-3">
            <span class="navbar-brand fw-bold mb-0" style="color: var(--jcrc-navy);">
                <i class="bi bi-hospital text-primary me-1"></i> JCRC Lubowa
            </span>
            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            @endif
        </nav>

        <main class="container-fluid p-4">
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

            {{-- Banner --}}
            <div class="doctor-banner p-4 mb-4 shadow-sm">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-dark fw-semibold mb-2">JCRC Lubowa Clinical Consultation Queue</span>
                        <h3 class="fw-bold mb-1">Welcome, {{ $authUser->name ?? 'Doctor' }}</h3>
                        <p class="mb-0 text-white text-opacity-75">
                            Review patient appointment requests assigned to you, inspect visit reasons, and update consultation statuses.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="badge bg-dark bg-opacity-25 px-3 py-2 fs-6">
                            <i class="bi bi-person-lines-fill me-1"></i> {{ $totalAssigned }} {{ Str::plural('Visit', $totalAssigned) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- KPI Cards --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Assigned Visits</div>
                            <div class="fs-2 fw-bold" style="color: var(--jcrc-navy);">{{ $totalAssigned }}</div>
                            <small class="text-muted">Total on your roster</small>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-calendar2-week"></i>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Pending Review</div>
                            <div class="fs-2 fw-bold text-warning">{{ $pendingCount }}</div>
                            <small class="text-muted">Awaiting action</small>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Confirmed / Active</div>
                            <div class="fs-2 fw-bold text-success">{{ $confirmedCount }}</div>
                            <small class="text-muted">Booked consultations</small>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="portal-card p-3 h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium">Completed</div>
                            <div class="fs-2 fw-bold" style="color: var(--jcrc-teal);">{{ $completedCount }}</div>
                            <small class="text-muted">Concluded visits</small>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Assigned Appointments Table --}}
            <section id="assigned-appointments" class="portal-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0" style="color: var(--jcrc-navy);">Assigned Patient Appointments</h5>
                        <small class="text-muted">Filter by status or search by patient, code, or reason</small>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <select id="doctorStatusFilter" class="form-select form-select-sm" style="width: 170px;">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="rescheduled">Rescheduled</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <div class="input-group input-group-sm" style="width: 240px;">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="doctorSearchInput" class="form-control" placeholder="Search patient, code, reason...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="doctorAppointmentsTable">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Patient</th>
                                <th>Service &amp; Reason</th>
                                <th>Date &amp; Time</th>
                                <th>Status</th>
                                @if (Route::has('staff.appointments.status'))
                                    <th class="text-end">Action</th>
                                @endif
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
                                    $formattedDate = \Carbon\Carbon::parse($appt->appointment_date)->format('D, d M Y');
                                    $timeStr = $appt->start_time ? substr((string) $appt->start_time, 0, 5) : '';
                                    $searchBlob = strtolower(
                                        ($appt->appointment_code ?? '') . ' ' .
                                        ($appt->patient->name ?? '') . ' ' .
                                        ($appt->service->name ?? '') . ' ' .
                                        ($appt->reason ?? '') . ' ' .
                                        $formattedDate
                                    );
                                @endphp
                                <tr class="doctor-appt-row"
                                    data-status="{{ strtolower($appt->status) }}"
                                    data-search="{{ $searchBlob }}">
                                    <td class="fw-semibold text-nowrap">{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $appt->patient->name ?? 'Patient' }}</div>
                                        <small class="text-muted">{{ $appt->patient->phone ?? ($appt->patient->email ?? '') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $appt->service->name ?? 'Clinic Service' }}</div>
                                        @if (!empty($appt->reason))
                                            <small class="text-muted d-block">{{ $appt->reason }}</small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <div>{{ $formattedDate }}</div>
                                        @if ($timeStr !== '')
                                            <small class="text-muted">{{ $timeStr }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $badge }} text-uppercase">{{ $appt->status }}</span>
                                    </td>
                                    @if (Route::has('staff.appointments.status'))
                                        <td class="text-end">
                                            <button type="button"
                                                    class="btn btn-outline-primary btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#doctorStatusModal"
                                                    data-action="{{ route('staff.appointments.status', $appt) }}"
                                                    data-code="{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}"
                                                    data-patient="{{ $appt->patient->name ?? 'Patient' }}"
                                                    data-status="{{ $appt->status }}">
                                                <i class="bi bi-pencil-square me-1"></i> Update
                                            </button>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No appointments are currently assigned to your account.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>

@if (Route::has('staff.appointments.status'))
<div class="modal fade" id="doctorStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" style="color: var(--jcrc-navy);">Update Visit Status</h5>
                    <small class="text-muted" id="doctorModalMeta"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="doctorStatusForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" id="doctorStatusSelect" class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="rescheduled">Rescheduled</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">Consultation Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Optional clinical remarks for audit log..."></textarea>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const statusFilterEl = document.getElementById('doctorStatusFilter');
    const searchInputEl = document.getElementById('doctorSearchInput');

    function filterDoctorRows() {
        const chosenStatus = (statusFilterEl?.value || '').trim().toLowerCase();
        const term = (searchInputEl?.value || '').trim().toLowerCase();

        document.querySelectorAll('.doctor-appt-row').forEach(row => {
            const rowStatus = row.getAttribute('data-status') || '';
            const rowSearch = row.getAttribute('data-search') || '';
            const okStatus = !chosenStatus || rowStatus === chosenStatus;
            const okSearch = !term || rowSearch.includes(term);
            row.style.display = (okStatus && okSearch) ? '' : 'none';
        });
    }

    statusFilterEl?.addEventListener('change', filterDoctorRows);
    searchInputEl?.addEventListener('input', filterDoctorRows);

    const doctorModalEl = document.getElementById('doctorStatusModal');
    if (doctorModalEl) {
        doctorModalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('doctorStatusForm').setAttribute('action', btn.getAttribute('data-action'));
            document.getElementById('doctorModalMeta').textContent =
                (btn.getAttribute('data-code') || '') + ' — ' + (btn.getAttribute('data-patient') || '');
            document.getElementById('doctorStatusSelect').value = btn.getAttribute('data-status') || 'pending';
        });
    }
</script>
</body>
</html>