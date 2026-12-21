@use('App\Support\ServiceLook')
@php
    $look = ServiceLook::for($service);
    $address = $facility->get('facility_address');
    $place = $facility->shortName().($address ? ', '.\Illuminate\Support\Str::before($address, ',') : '');
@endphp
<x-layouts.app title="Review your request">
    @include('patient.book.steps', ['current' => 3])

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="jc-panel">
                <div class="jc-panel-head d-flex gap-3 align-items-center">
                    <span class="jc-head-icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
                    <div>
                        <h2>Review Appointment Details</h2>
                        <p>Please confirm your appointment information below.</p>
                    </div>
                </div>

                <dl class="jc-rows is-boxed">
                    <div><dt><x-service-icon :icon="$look['icon']" class="is-bare" />Service</dt><dd>{{ $service->name }}</dd></div>
                    <div><dt><i class="bi bi-calendar3" aria-hidden="true"></i>Date</dt><dd>{{ $slot->start->format('D, j M Y') }}</dd></div>
                    <div><dt><i class="bi bi-clock" aria-hidden="true"></i>Time</dt><dd class="font-tabular">{{ $slot->start->format('h:i A') }} to {{ $slot->end->format('h:i A') }}</dd></div>
                    <div><dt><i class="bi bi-hourglass-split" aria-hidden="true"></i>Duration</dt><dd>{{ $service->duration_minutes }} minutes</dd></div>
                    <div><dt><i class="bi bi-geo-alt" aria-hidden="true"></i>Facility</dt><dd>{{ $place }}</dd></div>
                    <div><dt><i class="bi bi-person" aria-hidden="true"></i>Name</dt><dd>{{ auth()->user()->name }}</dd></div>
                </dl>

                <form method="POST" action="{{ route('patient.book.store', $service) }}" novalidate class="mt-4">
                    @csrf
                    <input type="hidden" name="starts_at" value="{{ $slot->start->format('Y-m-d\TH:i') }}">
                    <x-textarea name="patient_note" label="Anything staff should know? (optional)" maxlength="500" rows="2"
                        help="Practical information only, such as access needs or a preferred language. Please do not include medical details." />

                    <div class="jc-notes">
                        <h3><i class="bi bi-info-circle" aria-hidden="true"></i>Important Notes</h3>
                        <ul>
                            <li>
                                @if ($requiresApproval)
                                    Your request stays <strong>pending</strong> until staff confirm it. The time is held for you in the meantime.
                                @else
                                    Your appointment will be <strong>confirmed</strong> straight away.
                                @endif
                            </li>
                            <li>Please arrive 15 minutes before your appointment time.</li>
                            <li>You may reschedule up to {{ $rules['reschedule_cutoff_hours'] }} hours or cancel up to {{ $rules['cancellation_cutoff_hours'] }} hours before the visit.</li>
                            <li>Bring a valid identification document (ID).</li>
                        </ul>
                    </div>

                    <div class="form-check jc-agree">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" for="agree">
                            I confirm that the above information is correct and I agree to the
                            <a href="{{ route('terms') }}" target="_blank">Terms of Use</a> and <a href="{{ route('privacy') }}" target="_blank">Privacy Notice</a>.
                        </label>
                    </div>

                    <div class="jc-panel-foot">
                        <a href="{{ route('patient.book.slots', [$service, 'date' => $slot->start->toDateString()]) }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back</a>
                        <button type="submit" class="btn btn-primary" data-needs-agree><i class="bi bi-calendar-check me-2" aria-hidden="true"></i>{{ $requiresApproval ? 'Send request' : 'Confirm Appointment' }}</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="jc-photo-card mb-4">
                <img src="{{ asset('images/jcrc-entrance.jpg') }}" alt="">
            </div>
            <div class="jc-info">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <div>
                    <h3>What Happens Next?</h3>
                    <p class="mb-0">
                        @if ($requiresApproval)
                            You will receive a notification once your appointment is confirmed. You can also check the status in <a href="{{ route('patient.appointments.index') }}">My Appointments</a>.
                        @else
                            You will get a reference straight away. You can find it any time in <a href="{{ route('patient.appointments.index') }}">My Appointments</a>.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
