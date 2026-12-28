<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appointments Report | JCRC Lubowa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jcrc-navy: #0d3b66;
            --jcrc-bg: #f4f7fb;
        }

        body {
            background-color: var(--jcrc-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1f2937;
        }

        .report-sheet {
            max-width: 1140px;
            margin: 2rem auto;
            background: #ffffff;
            border: 1px solid #e5ecf4;
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            box-shadow: 0 8px 24px rgba(13, 59, 102, 0.05);
        }

        .summary-box {
            border: 1px solid #e5ecf4;
            border-radius: 0.75rem;
            padding: 0.9rem 1rem;
            background: #f9fbfe;
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .no-print {
                display: none !important;
            }

            .report-sheet {
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                max-width: 100% !important;
            }

            .table th,
            .table td {
                padding: 0.45rem 0.6rem !important;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
@php
    $appointments = $appointments ?? collect();
    $total = $appointments->count();
    $confirmed = $appointments->where('status', 'confirmed')->count();
    $pending = $appointments->where('status', 'pending')->count();
    $completed = $appointments->where('status', 'completed')->count();
    $cancelled = $appointments->where('status', 'cancelled')->count();
@endphp

<div class="report-sheet">
    {{-- Action Toolbar (Hidden when printing) --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom no-print">
        <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('staff.appointments.export.csv') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-filetype-csv me-1"></i> Export CSV
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-printer me-1"></i> Print / Save PDF
            </button>
        </div>
    </div>

    {{-- Report Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="text-uppercase small fw-bold text-primary mb-1">
                Joint Clinical Research Centre &mdash; Lubowa
            </div>
            <h2 class="fw-bold mb-1" style="color: var(--jcrc-navy);">
                Patient Appointments Summary Report
            </h2>
            <div class="text-muted small">
                Generated on {{ now()->format('l, d M Y \a\t H:i') }} by {{ Auth::user()->name ?? 'Staff' }}
            </div>
        </div>
        <div class="text-md-end small text-muted">
            <div class="fw-semibold text-dark">JCRC Lubowa Clinic</div>
            <div>Lubowa Hill, Kampala, Uganda</div>
        </div>
    </div>

    {{-- Summary Strip --}}
    <div class="row g-3 mb-4">
        <div class="col">
            <div class="summary-box">
                <div class="small text-muted">Total</div>
                <div class="fs-4 fw-bold" style="color: var(--jcrc-navy);">{{ $total }}</div>
            </div>
        </div>
        <div class="col">
            <div class="summary-box">
                <div class="small text-muted">Pending</div>
                <div class="fs-4 fw-bold text-warning">{{ $pending }}</div>
            </div>
        </div>
        <div class="col">
            <div class="summary-box">
                <div class="small text-muted">Confirmed</div>
                <div class="fs-4 fw-bold text-info">{{ $confirmed }}</div>
            </div>
        </div>
        <div class="col">
            <div class="summary-box">
                <div class="small text-muted">Completed</div>
                <div class="fs-4 fw-bold text-success">{{ $completed }}</div>
            </div>
        </div>
        <div class="col">
            <div class="summary-box">
                <div class="small text-muted">Cancelled</div>
                <div class="fs-4 fw-bold text-danger">{{ $cancelled }}</div>
            </div>
        </div>
    </div>

    {{-- Appointments Table --}}
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Code</th>
                    <th>Patient</th>
                    <th>Service</th>
                    <th>Clinician</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $index => $appt)
                    @php
                        $badgeClass = match ($appt->status) {
                            'confirmed'   => 'bg-success',
                            'pending'     => 'bg-warning text-dark',
                            'completed'   => 'bg-primary',
                            'rescheduled' => 'bg-info text-dark',
                            'cancelled'   => 'bg-danger',
                            default       => 'bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $appt->appointment_code ?? ('APT-' . $appt->id) }}</td>
                        <td>{{ $appt->patient->name ?? 'Patient' }}</td>
                        <td>{{ $appt->service->name ?? 'Clinic Service' }}</td>
                        <td>{{ $appt->staff->name ?? 'Clinician' }}</td>
                        <td>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}</td>
                        <td>
                            {{ $appt->start_time ? \Carbon\Carbon::parse($appt->start_time)->format('H:i') : '—' }}
                        </td>
                        <td>
                            <span class="badge {{ $badgeClass }} text-uppercase">{{ $appt->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            No appointment records found for this report.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>