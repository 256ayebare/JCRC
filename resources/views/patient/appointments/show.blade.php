@use('App\Support\ServiceLook')
@use('App\Enums\AppointmentStatus')
@php
    $look = ServiceLook::for($appointment->service);
    $address = $facility->get('facility_address');
    $place = $facility->shortName().($address ? ', '.\Illuminate\Support\Str::before($address, ',') : '');
    $justBooked = session('booked');
    $pending = $appointment->status === AppointmentStatus::Pending;
@endphp
<x-layouts.app :title="'Appointment '.$appointment->reference">
    @if ($justBooked)
        @include('patient.book.steps', ['current' => 4])

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="jc-panel">
                    <div class="jc-success" role="status">
                        <span class="jc-success-badge" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                        <h2>{{ $pending ? 'Appointment Request Submitted!' : 'Appointment Booked!' }}</h2>
                        <p>
                            @if ($pending)
                                Your appointment has been received successfully and is awaiting confirmation by our staff.
                            @else
                                Your appointment is confirmed. We look forward to seeing you.
                            @endif
                        </p>
                        <div class="jc-ref">
                            <span class="jc-ref-label">Appointment Reference</span>
                            <span class="jc-ref-code font-tabular" id="ref-code">{{ $appointment->reference }}</span>
                            <button type="button" class="jc-ref-copy" data-copy="#ref-code" aria-label="Copy reference"><i class="bi bi-copy" aria-hidden="true"></i></button>
                        </div>
                    </div>

                    <dl class="jc-rows is-boxed">
                        <div><dt><x-service-icon :icon="$look['icon']" class="is-bare" />Service</dt><dd>{{ $appointment->service->name }}</dd></div>
                        <div><dt><i class="bi bi-calendar3" aria-hidden="true"></i>Date</dt><dd>{{ $appointment->starts_at->format('D, j M Y') }}</dd></div>
                        <div><dt><i class="bi bi-clock" aria-hidden="true"></i>Time</dt><dd>{{ $appointment->starts_at->format('h:i A') }}</dd></div>
                        <div><dt><i class="bi bi-hourglass-split" aria-hidden="true"></i>Duration</dt><dd>{{ $appointment->service->duration_minutes }} minutes</dd></div>
                        <div><dt><i class="bi bi-geo-alt" aria-hidden="true"></i>Facility</dt><dd>{{ $place }}</dd></div>
                    </dl>

                    <div class="jc-info mt-4">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <p class="mb-0">
                            @if ($pending)
                                You will receive a notification once your appointment is confirmed. You can also check the status in <a href="{{ route('patient.appointments.index') }}">My Appointments</a>.
                            @else
                                We will remind you before the visit. You can also find it in <a href="{{ route('patient.appointments.index') }}">My Appointments</a>.
                            @endif
                        </p>
                    </div>

                    <div class="jc-panel-foot">
                        <a href="{{ route('patient.book') }}" class="btn btn-outline-primary"><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Book Another Appointment</a>
                        <a href="{{ route('patient.appointments.index') }}" class="btn btn-primary">View My Appointments<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="jc-panel p-0 overflow-hidden">
                    <img src="{{ asset('images/jcrc-entrance.jpg') }}" alt="" class="jc-next-photo">
                    <div class="p-4">
                        <h2 class="jc-card-title">Next Steps</h2>
                        <ul class="jc-next-steps">
                            @if ($pending)
                                <li><span><i class="bi bi-envelope" aria-hidden="true"></i></span><div><strong>Watch for a confirmation notification</strong>We will let you know once your appointment is approved.</div></li>
                            @endif
                            <li><span><i class="bi bi-calendar-check" aria-hidden="true"></i></span><div><strong>Arrive on time</strong>Please come at least 15 minutes before your scheduled time.</div></li>
                            <li><span><i class="bi bi-person-vcard" aria-hidden="true"></i></span><div><strong>Bring a valid ID</strong>Carry a valid identification document for verification at the facility.</div></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @else
        <x-page-header :title="'Appointment '.$appointment->reference" crumb="My Appointments" :back="route('patient.appointments.index')" back-label="My appointments" />

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="jc-panel mb-4">
                    <div class="jc-panel-head d-flex gap-3 align-items-center">
                        <x-service-icon :icon="$look['icon']" />
                        <div class="flex-grow-1 min-w-0">
                            <h2>{{ $appointment->service->name }}</h2>
                            <p>Reference <span class="font-tabular fw-semibold">{{ $appointment->reference }}</span></p>
                        </div>
                        <x-status-badge :status="$appointment->status" />
                    </div>
                    <dl class="jc-rows is-boxed">
                        <div><dt><i class="bi bi-calendar3" aria-hidden="true"></i>Date</dt><dd>{{ $appointment->starts_at->format('l j F Y') }}</dd></div>
                        <div><dt><i class="bi bi-clock" aria-hidden="true"></i>Time</dt><dd class="font-tabular">{{ $appointment->starts_at->format('h:i A') }} to {{ $appointment->ends_at->format('h:i A') }}</dd></div>
                        <div><dt><i class="bi bi-hourglass-split" aria-hidden="true"></i>Duration</dt><dd>{{ $appointment->service->duration_minutes }} minutes</dd></div>
                        <div><dt><i class="bi bi-geo-alt" aria-hidden="true"></i>Facility</dt><dd>{{ $place }}</dd></div>
                        @if ($appointment->patient_note)
                            <div><dt><i class="bi bi-chat-left-text" aria-hidden="true"></i>Your note</dt><dd>{{ $appointment->patient_note }}</dd></div>
                        @endif
                        @if ($appointment->status_reason && ! $appointment->isActive())
                            <div><dt><i class="bi bi-person-badge" aria-hidden="true"></i>Message from staff</dt><dd>{{ $appointment->status_reason }}</dd></div>
                        @endif
                    </dl>
                </div>

                @if ($appointment->isActive())
                    <div class="jc-panel" id="change">
                        <h2 class="jc-card-title">Change this appointment</h2>
                        @if ($canReschedule->allowed())
                            <a href="{{ route('patient.appointments.reschedule', $appointment) }}" class="jc-quick is-green mb-3"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span>Choose a different time</span></a>
                        @else
                            <p class="small text-muted">{{ $canReschedule->message() }}</p>
                        @endif

                        @if ($canCancel->allowed())
                            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}" id="cancel" data-confirm="Cancel your appointment on {{ $appointment->starts_at->format('l j F \a\t h:i A') }}? This cannot be undone." data-confirm-button="Cancel appointment">
                                @csrf
                                <x-input name="reason" label="Reason for cancelling (optional)" maxlength="255" />
                                <button type="submit" class="btn btn-outline-danger"><i class="bi bi-x-circle me-2" aria-hidden="true"></i>Cancel appointment</button>
                            </form>
                        @elseif ($canCancel->message() !== $canReschedule->message())
                            <p class="small text-muted mb-0">{{ $canCancel->message() }}</p>
                        @endif

                        @if ((! $canCancel->allowed() || ! $canReschedule->allowed()) && ($phone = $facility->get('facility_phone')))
                            <a href="{{ $facility->telLink($phone) }}" class="btn btn-outline-secondary mt-3">
                                <i class="bi bi-telephone me-1" aria-hidden="true"></i>Call reception: {{ $phone }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="col-lg-5">
                <div class="jc-panel">
                    <h2 class="jc-card-title">History</h2>
                    <x-status-history :changes="$appointment->statusChanges->sortBy('id')" :show-actor="false" />
                </div>
            </div>
        </div>
    @endif
</x-layouts.app>
