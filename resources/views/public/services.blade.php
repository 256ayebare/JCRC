@use('App\Models\AvailabilityWindow')
@use('App\Support\ServiceLook')
<x-layouts.public title="Services">
    <section class="jc-banner">
        @php
            $slides = ['jcrc-entrance.jpg', 'hero/jcrc-1.jpg', 'hero/jcrc-2.jpg', 'hero/jcrc-3.jpg', 'hero/jcrc-4.jpg'];
        @endphp
        <div class="jc-banner-photo" data-slider>
            @foreach ($slides as $i => $file)
                <img src="{{ asset('images/'.$file) }}" alt="" @class(['jc-slide', 'jc-bpos-'.($i + 1), 'is-active' => $i === 0]) @if ($i > 0) loading="lazy" @endif>
            @endforeach
            <div class="jc-slider-dots" role="group" aria-label="Photos">
                @foreach ($slides as $i => $file)
                    <button type="button" @class(['is-active' => $i === 0]) data-slide="{{ $i }}" aria-label="Show photo {{ $i + 1 }} of {{ count($slides) }}" @if ($i === 0) aria-current="true" @endif></button>
                @endforeach
            </div>
        </div>
        <div class="container position-relative">
            <span class="jc-eyebrow is-light">Our services</span>
            <h1>Clinical Services at {{ $facility->shortName() }}</h1>
            <p>Access professional and confidential clinical services with a scheduled appointment at your convenience.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="jc-section-title">Available Services</h2>
                <p class="text-muted mb-0">Book an appointment for the service you need. Public holidays and other closures are excluded automatically.</p>
            </div>
            @if ($services->count() > 1)
                <div class="jc-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label for="service-search" class="visually-hidden">Search for a service</label>
                    <input type="search" id="service-search" class="form-control" placeholder="Search for a service..." data-filter="[data-service-card]">
                </div>
            @endif
        </div>

        <div class="row g-4">
            @forelse ($services as $service)
                @php
                    $next = $nextSlots[$service->id] ?? null;
                    $look = ServiceLook::for($service);
                    $bookUrl = auth()->guest() ? route('register') : (auth()->user()->isPatient() ? route('patient.book.slots', $service) : null);
                @endphp
                <div class="col-xl-6" data-service-card data-search="{{ mb_strtolower($service->name.' '.$service->description) }}">
                    <article class="jc-svc-card" id="service-{{ $service->id }}">
                        <div class="jc-svc-body">
                            <div class="d-flex gap-3 align-items-start">
                                <x-service-icon :icon="$look['icon']" />
                                <div class="min-w-0">
                                    <h3>{{ $service->name }}</h3>
                                    <p>{{ $service->description }}</p>
                                </div>
                            </div>
                            <div class="jc-svc-meta">
                                <span><i class="bi bi-calendar3" aria-hidden="true"></i>{{ $service->duration_minutes }} minutes</span>
                                @if ($hours = ServiceLook::hours($service))
                                    <span><i class="bi bi-clock" aria-hidden="true"></i>{{ $hours }}</span>
                                @endif
                            </div>
                            <p class="jc-svc-next">
                                @if ($next)
                                    <i class="bi bi-calendar-check" aria-hidden="true"></i>Next free: {{ $next->start->format('D j M, g:i A') }}
                                @else
                                    <i class="bi bi-calendar-x" aria-hidden="true"></i>No free times in the next 3 weeks
                                @endif
                            </p>
                            @if ($bookUrl)
                                <a href="{{ $bookUrl }}" class="btn btn-primary jc-btn-wide" @guest data-bs-toggle="modal" data-bs-target="#register-modal" @endguest>
                                    <i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Book Appointment<i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                                    <span class="visually-hidden"> for {{ $service->name }}</span>
                                </a>
                            @endif
                            <details class="jc-hours">
                                <summary>Opening hours</summary>
                                <table class="table table-sm mb-0">
                                    <tbody>
                                        @foreach ($service->availabilityWindows->sortBy(fn ($w) => [($w->day_of_week + 6) % 7, $w->start_time])->groupBy('day_of_week') as $day => $windows)
                                            <tr>
                                                <th scope="row" class="fw-medium w-50">{{ AvailabilityWindow::DAY_NAMES[$day] }}</th>
                                                <td class="font-tabular">
                                                    {{ $windows->map(fn ($w) => substr($w->start_time, 0, 5).'–'.substr($w->end_time, 0, 5))->join(', ') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </details>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="card"><x-empty-state icon="calendar-x" title="No services are open for booking at the moment." /></div>
                </div>
            @endforelse
        </div>
        <p class="text-muted text-center mt-4 d-none" data-filter-empty="[data-service-card]">No services match your search.</p>
    </div>

    @php
        $address = $facility->get('facility_address');
        $hours = $facility->get('facility_reception_hours');
        $phone = $facility->get('facility_phone');
        $email = $facility->get('facility_email');
    @endphp
    <section class="jc-visit" aria-labelledby="visit-heading">
        <div class="container">
            <div class="section-head">
                <span class="jc-eyebrow">Plan your visit</span>
                <h2 id="visit-heading">Before you come to {{ $facility->shortName() }}</h2>
                <p>Everything you need to know for a smooth visit to the {{ $facility->name() }}.</p>
            </div>
            <div class="jc-visit-grid">
                <div class="jc-visit-card">
                    <span class="jc-visit-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <h3>Where to find us</h3>
                    <p>{{ $facility->name() }}@if ($address)<br>{{ $address }}@endif</p>
                </div>
                <div class="jc-visit-card">
                    <span class="jc-visit-icon"><i class="bi bi-clock" aria-hidden="true"></i></span>
                    <h3>Reception hours</h3>
                    <p>{{ $hours ?: 'See each service for its opening hours.' }}<br>Each service above also lists its own hours.</p>
                </div>
                <div class="jc-visit-card">
                    <span class="jc-visit-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                    <h3>What to bring</h3>
                    <p>Your appointment reference, a form of identification and any previous medical documents. Arrive 15 minutes early.</p>
                </div>
                <div class="jc-visit-card">
                    <span class="jc-visit-icon"><i class="bi bi-headset" aria-hidden="true"></i></span>
                    <h3>Need help?</h3>
                    <p>
                        @if ($phone)
                            Call <a href="{{ $facility->telLink($phone) }}">{{ $phone }}</a>@if ($email) or email <a href="mailto:{{ $email }}">{{ $email }}</a>@endif.
                        @elseif ($email)
                            Email <a href="mailto:{{ $email }}">{{ $email }}</a>.
                        @else
                            Visit our <a href="{{ route('contact') }}">contact page</a> or ask at reception.
                        @endif
                        Not for emergencies.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
