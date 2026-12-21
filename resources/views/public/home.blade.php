@use('App\Support\ServiceLook')
@php
    $rules = app(\App\Support\BookingRules::class)->all();
    $user = auth()->user();
    $bookUrl = ! $user ? route('register') : ($user->isPatient() ? route('patient.book') : route('dashboard'));
    $address = $facility->get('facility_address');
    $where = $facility->name().($facility->shortName() !== $facility->name() ? ' ('.$facility->shortName().')' : '').($address ? ', '.\Illuminate\Support\Str::before($address, ',') : '');
@endphp
<x-layouts.public>
    <section class="jc-hero">
        @php
            $slides = [
                ['jcrc-1.jpg', 'Joint Clinical Research Centre head offices sign', 'center 38%'],
                ['jcrc-2.jpg', 'A laboratory technician examining a sample under a microscope', 'center 40%'],
                ['jcrc-3.jpg', 'Staff and visitors touring a JCRC laboratory', 'center 30%'],
                ['jcrc-4.jpg', 'JCRC staff and partners outside a JCRC building', 'center 45%'],
            ];
        @endphp
        <div class="jc-hero-photo" data-slider>
            @foreach ($slides as $i => [$file, $alt, $pos])
                <img src="{{ asset('images/hero/'.$file) }}" alt="{{ $alt }}" @class(['jc-slide', 'jc-pos-'.($i + 1), 'is-active' => $i === 0]) @if ($i > 0) loading="lazy" @endif>
            @endforeach
            <div class="jc-slider-dots" role="group" aria-label="Photos">
                @foreach ($slides as $i => $slide)
                    <button type="button" @class(['is-active' => $i === 0]) data-slide="{{ $i }}" aria-label="Show photo {{ $i + 1 }} of {{ count($slides) }}" @if ($i === 0) aria-current="true" @endif></button>
                @endforeach
            </div>
        </div>
        <div class="container position-relative">
            <div class="jc-hero-copy">
                <h1>Book Your<br>Clinic Appointment <span class="jc-underline">Online</span></h1>
                <p class="jc-hero-lead">A simple, secure and convenient way to schedule your visit at the {{ $where }}.</p>

                <ul class="jc-hero-points">
                    <li><span><i class="bi bi-calendar3" aria-hidden="true"></i></span>Choose a Date<br>and Time</li>
                    <li><span><i class="bi bi-clock" aria-hidden="true"></i></span>Avoid Long<br>Queues</li>
                    <li><span><i class="bi bi-shield-check" aria-hidden="true"></i></span>Secure and<br>Confidential</li>
                </ul>

                <div class="jc-hero-actions">
                    <a href="{{ $bookUrl }}" class="btn btn-primary btn-lg" @guest data-bs-toggle="modal" data-bs-target="#register-modal" @endguest><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Book Appointment</a>
                    <a href="{{ route('services') }}" class="btn btn-outline-primary btn-lg bg-white"><i class="bi bi-grid me-2" aria-hidden="true"></i>Our Services</a>
                </div>

                @if ($phone = $facility->get('facility_phone'))
                    <p class="small text-muted mt-4 mb-0">
                        Prefer to talk to someone? Call <a href="{{ $facility->telLink($phone) }}">{{ $phone }}</a>@if ($hours = $facility->get('facility_reception_hours')), {{ $hours }}@endif.
                    </p>
                @endif
            </div>
        </div>
    </section>

    <section class="jc-strip" aria-label="Services">
        <div class="container">
            @if ($services->isEmpty())
                <div class="card"><x-empty-state icon="calendar-x" title="No services are open for booking at the moment." /></div>
            @else
                <div class="jc-strip-grid">
                    @foreach ($services->take(4) as $service)
                        @php
                            $look = ServiceLook::for($service);
                            $slot = $nextSlots[$service->id] ?? null;
                        @endphp
                            <a href="{{ route('services') }}#service-{{ $service->id }}" class="jc-strip-card">
                                <x-service-icon :icon="$look['icon']" />
                                <span class="min-w-0">
                                    <span class="jc-strip-title">{{ $service->name }}</span>
                                    <span class="jc-strip-text">{{ $service->description }}</span>
                                    <span class="jc-strip-next"><i class="bi bi-clock" aria-hidden="true"></i>
                                        @if ($slot)
                                            Next free:
                                            @if ($slot->start->isToday())
                                                Today, {{ $slot->start->format('g:i A') }}
                                            @elseif ($slot->start->isTomorrow())
                                                Tomorrow, {{ $slot->start->format('g:i A') }}
                                            @else
                                                {{ $slot->start->format('D j M, g:i A') }}
                                            @endif
                                        @else
                                            Fully booked for 3 weeks
                                        @endif
                                    </span>
                                </span>
                                <i class="bi bi-arrow-right jc-strip-arrow" aria-hidden="true"></i>
                            </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section jc-how" aria-labelledby="how-heading">
        <div class="container">
            <div class="section-head">
                <span class="jc-eyebrow">Booking steps</span>
                <h2 id="how-heading">How booking works</h2>
                <p>From creating your account to attending your appointment. Booking takes about two minutes.</p>
            </div>
            <ol class="jc-how-steps">
                <li>
                    <img src="{{ asset('images/steps/step-1.jpg') }}" alt="" class="jc-how-photo jc-how-photo-1" loading="lazy" width="640" height="400">
                    <div class="jc-how-body">
                    <span class="jc-how-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
                    <h3>Create an account</h3>
                    <p>You need a name, email address, phone number and date of birth. Your account is ready to use as soon as it is created.</p>
                    </div>
                </li>
                <li>
                    <img src="{{ asset('images/steps/step-2.jpg') }}" alt="" class="jc-how-photo jc-how-photo-2" loading="lazy" width="640" height="400">
                    <div class="jc-how-body">
                    <span class="jc-how-icon"><i class="bi bi-clipboard2-pulse" aria-hidden="true"></i></span>
                    <h3>Choose a service</h3>
                    <p>Each service has its own appointment length and opening hours.</p>
                    </div>
                </li>
                <li>
                    <img src="{{ asset('images/steps/step-3.jpg') }}" alt="" class="jc-how-photo jc-how-photo-3" loading="lazy" width="640" height="400">
                    <div class="jc-how-body">
                    <span class="jc-how-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
                    <h3>Pick a date and time</h3>
                    <p>Only free times are shown. You can book from {{ $rules['min_notice_hours'] }} {{ Str::plural('hour', $rules['min_notice_hours']) }} ahead up to {{ $rules['max_advance_days'] }} days ahead.</p>
                    </div>
                </li>
                <li>
                    <img src="{{ asset('images/steps/step-4.jpg') }}" alt="" class="jc-how-photo jc-how-photo-4" loading="lazy" width="640" height="400">
                    <div class="jc-how-body">
                    <span class="jc-how-icon"><i class="bi bi-send-check" aria-hidden="true"></i></span>
                    <h3>Review and send your request</h3>
                    <p>
                        You receive a reference number straight away.
                        @if ($rules['approval_mode'] === 'manual')
                            Staff then review the request; you are notified when it is confirmed or if it cannot be accepted.
                        @else
                            Your appointment is confirmed immediately.
                        @endif
                    </p>
                    </div>
                </li>
                <li>
                    <img src="{{ asset('images/steps/step-5.jpg') }}" alt="" class="jc-how-photo jc-how-photo-5" loading="lazy" width="640" height="400">
                    <div class="jc-how-body">
                    <span class="jc-how-icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span>
                    <h3>Manage your appointment</h3>
                    <p>You can reschedule up to {{ $rules['reschedule_cutoff_hours'] }} hours before and cancel up to {{ $rules['cancellation_cutoff_hours'] }} hours before the start time. After that, please <a href="{{ route('contact') }}">contact reception</a>.</p>
                    </div>
                </li>
            </ol>

            <div class="jc-statuses">
                <div class="jc-statuses-head">
                    <h3>Appointment statuses</h3>
                    <p>The status on your appointment tells you where it stands.</p>
                </div>
                <h4 class="jc-status-group">The usual path</h4>
                <ol class="jc-status-flow">
                        <li>
                            <span class="jc-status-icon jc-status-pending"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                            <div><x-status-badge :status="\App\Enums\AppointmentStatus::Pending" /><p>Your request has been received and is waiting for staff to review it. The time is held for you.</p></div>
                        </li>
                        <li>
                            <span class="jc-status-icon jc-status-confirmed"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
                            <div><x-status-badge :status="\App\Enums\AppointmentStatus::Confirmed" /><p>Your appointment is booked.</p></div>
                        </li>
                        <li>
                            <span class="jc-status-icon jc-status-completed"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                            <div><x-status-badge :status="\App\Enums\AppointmentStatus::Completed" /><p>You attended the appointment.</p></div>
                        </li>
                </ol>
                <h4 class="jc-status-group">Other outcomes</h4>
                <ul class="jc-status-other">
                        <li>
                            <span class="jc-status-icon jc-status-declined"><i class="bi bi-x-octagon" aria-hidden="true"></i></span>
                            <div><x-status-badge :status="\App\Enums\AppointmentStatus::Declined" /><p>Staff could not accept the request. The reason is shown on the appointment page.</p></div>
                        </li>
                        <li>
                            <span class="jc-status-icon jc-status-cancelled"><i class="bi bi-calendar-x" aria-hidden="true"></i></span>
                            <div><x-status-badge :status="\App\Enums\AppointmentStatus::Cancelled" /><p>The appointment was cancelled by you or by the facility.</p></div>
                        </li>
                        <li>
                            <span class="jc-status-icon jc-status-noshow"><i class="bi bi-person-slash" aria-hidden="true"></i></span>
                            <div><x-status-badge :status="\App\Enums\AppointmentStatus::NoShow" /><p>The appointment was recorded as missed.</p></div>
                        </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="jc-photo-cards">
                <article class="jc-photo-card">
                    <div class="jc-photo-card-img"><img src="{{ asset('images/hero/jcrc-2.jpg') }}" alt="" loading="lazy" class="jc-pc-1"></div>
                    <span class="jc-photo-card-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                    <h3>Your details stay private</h3>
                    <p>Only appointment information is stored. Emails contain the reference and time, never medical details.</p>
                </article>
                <article class="jc-photo-card">
                    <div class="jc-photo-card-img"><img src="{{ asset('images/hero/jcrc-3.jpg') }}" alt="" loading="lazy" class="jc-pc-2"></div>
                    <span class="jc-photo-card-icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span>
                    <h3>Change of plans</h3>
                    <p>Reschedule up to {{ $rules['reschedule_cutoff_hours'] }} hours before, or cancel up to {{ $rules['cancellation_cutoff_hours'] }} hours before, so the time goes to someone else.</p>
                </article>
                <article class="jc-photo-card">
                    <div class="jc-photo-card-img"><img src="{{ asset('images/hero/jcrc-4.jpg') }}" alt="" loading="lazy" class="jc-pc-3"></div>
                    <span class="jc-photo-card-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                    <h3>Reminders</h3>
                    <p>We remind you {{ $rules['reminder_hours_before'] }} hours before every confirmed appointment.</p>
                </article>
            </div>

            @php
                $soonest = $services->map(fn ($svc) => ['service' => $svc, 'slot' => $nextSlots[$svc->id] ?? null])
                    ->filter(fn ($row) => $row['slot'])
                    ->sortBy(fn ($row) => $row['slot']->start)
                    ->first();
            @endphp
            <div class="jc-cta">
                <svg class="jc-cta-mark" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path d="M36 4h28v32h32v28H64v32H36V64H4V36h32z"/></svg>
                <div class="jc-cta-copy">
                    <h2>Ready to book?</h2>
                    <p>Pick a time that suits you. Your reference number arrives as soon as you send the request.</p>
                    <div class="jc-cta-actions">
                        @auth
                            <a href="{{ $bookUrl }}" class="btn btn-lg jc-btn-gold"><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Book appointment</a>
                            <a href="{{ route('dashboard') }}" class="btn btn-lg btn-outline-light">Open my dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-lg jc-btn-gold" data-bs-toggle="modal" data-bs-target="#register-modal"><i class="bi bi-person-plus me-2" aria-hidden="true"></i>Create an account</a>
                            <a href="{{ route('login') }}" class="btn btn-lg btn-outline-light" data-bs-toggle="modal" data-bs-target="#login-modal">Sign in</a>
                        @endauth
                    </div>
                    <ul class="jc-cta-facts">
                        <li><i class="bi bi-stopwatch" aria-hidden="true"></i>Takes about two minutes</li>
                        <li><i class="bi bi-arrow-repeat" aria-hidden="true"></i>Reschedule or cancel online</li>
                    </ul>
                </div>

                @if ($soonest)
                    <div class="jc-ticket" aria-label="Next free appointment">
                        <div class="jc-ticket-main">
                            <span class="jc-ticket-label">Next free appointment</span>
                            <strong class="jc-ticket-day">
                                @if ($soonest['slot']->start->isToday())
                                    Today
                                @elseif ($soonest['slot']->start->isTomorrow())
                                    Tomorrow
                                @else
                                    {{ $soonest['slot']->start->format('l') }}
                                @endif
                            </strong>
                            <span class="jc-ticket-time">{{ $soonest['slot']->start->format('g:i') }}<small>{{ $soonest['slot']->start->format('A') }}</small></span>
                            <span class="jc-ticket-date">{{ $soonest['slot']->start->format('l j F Y') }}</span>
                        </div>
                        <div class="jc-ticket-stub">
                            <x-service-icon :icon="\App\Support\ServiceLook::for($soonest['service'])['icon']" />
                            <span>
                                <span class="jc-ticket-svc">{{ $soonest['service']->name }}</span>
                                <span class="jc-ticket-len">{{ $soonest['service']->duration_minutes }} minutes at {{ $facility->shortName() }}</span>
                            </span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="jc-emergency" role="note">
                <span class="jc-emergency-icon"><i class="bi bi-heart-pulse" aria-hidden="true"></i></span>
                <div class="jc-emergency-text">
                    <strong>Not for emergencies</strong>
                    <p>If you need urgent medical care, go to the nearest health facility and do not wait for an online appointment.</p>
                </div>
                @if ($emergency = $facility->get('facility_emergency_phone'))
                    <a href="{{ $facility->telLink($emergency) }}" class="btn jc-emergency-call"><i class="bi bi-telephone-fill me-2" aria-hidden="true"></i>Call {{ $emergency }}</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
