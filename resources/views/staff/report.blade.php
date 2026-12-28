<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JCRC Lubowa — Appointment Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 shadow-sm rounded">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Joint Clinical Research Centre (JCRC), Lubowa</h4>
                <div class="text-muted small">Patient Appointment Scheduling Report • Generated {{ now()->format('d M Y H:i') }}</div>
                @if ($search || $statusFilter)
                    <div class="small mt-1">
                        Filters:
                        @if ($search) <span class="badge bg-secondary">Search: {{ $search }}</span> @endif
                        @if ($statusFilter) <span class="badge bg-info text-dark">Status: {{ ucfirst($statusFilter) }}</span> @endif
                    </div>
                @endif
            </div>
            <div class="no-print d-flex gap-2">
                <button onclick="window.print()" class="btn btn-sm btn-primary">Print / Save PDF</button>
                <a href="{{ route('staff.dashboard') }}" class="btn btn-sm btn-outline-secondary">Back</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Patient</th>
                        <th>Patient #</th>
                        <th>Service</th>
                        <th>Doctor</th>
                        <th>Date &amp; Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $apt)
                        <tr>
                            <td class="fw-semibold">{{ $apt->appointment_code }}</td>
                            <td>{{ $apt->patient->name ?? 'N/A' }}</td>
                            <td>{{ $apt->patient->patientProfile->patient_number ?? 'N/A' }}</td>
                            <td>{{ $apt->service->name ?? 'N/A' }}</td>
                            <td>{{ $apt->staff->name ?? 'Unassigned' }}</td>
                            <td>{{ $apt->appointment_date->format('d M Y') }} {{ substr($apt->start_time, 0, 5) }}</td>
                            <td class="text-uppercase">{{ $apt->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted text-center">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>