@use('App\Support\ServiceLook')
@php
    $look = ServiceLook::for($service);
    $chosen = $picker->selected ? \Carbon\CarbonImmutable::parse($picker->selected) : null;
    $hours = ServiceLook::hours($service->loadMissing('availabilityWindows'));
@endphp
<x-layouts.app :title="'Book: '.$service->name">
    @include('patient.book.steps', ['current' => 2])

    <div class="row g-4">
        <div class="col-xl-8">
            <x-time-picker
                :picker="$picker"
                :base-url="route('patient.book.slots', $service)"
                :slot-url="fn ($slot) => route('patient.book.review', [$service, 'start' => $slot->start->format('Y-m-d\TH:i')])"
            >
                <x-slot:heading>
                    <h2>Choose Appointment Date &amp; Time</h2>
                    <p>Select a convenient date and an available time slot for your {{ mb_strtolower($service->name) }}.</p>
                </x-slot:heading>

                @if ($hours)
                    <div class="jc-note mt-4">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <span>{{ $service->name }} appointments are available {{ $hours }}.</span>
                    </div>
                @endif

                <div class="jc-panel-foot">
                    <a href="{{ route('patient.book') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back</a>
                    <a href="#" class="btn btn-primary disabled" aria-disabled="true" data-continue>Continue to Review<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
                </div>
            </x-time-picker>
        </div>

        <div class="col-xl-4">
            <aside class="jc-panel jc-summary" aria-label="Booking summary">
                <h2>Booking Summary</h2>
                <div class="d-flex gap-3 align-items-start mb-3">
                    <x-service-icon :icon="$look['icon']" />
                    <div>
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->description }}</p>
                    </div>
                </div>
                <dl class="jc-rows">
                    <div><dt><i class="bi bi-calendar3" aria-hidden="true"></i>Date</dt><dd data-summary-date>{{ $chosen ? $chosen->format('D, j M Y') : 'Not chosen yet' }}</dd></div>
                    <div><dt><i class="bi bi-clock" aria-hidden="true"></i>Time</dt><dd data-summary-time>Not chosen yet</dd></div>
                    <div><dt><i class="bi bi-hourglass-split" aria-hidden="true"></i>Duration</dt><dd>{{ $service->duration_minutes }} minutes</dd></div>
                    <div><dt><i class="bi bi-geo-alt" aria-hidden="true"></i>Facility</dt><dd>{{ $facility->shortName() }}{{ ($a = $facility->get('facility_address')) ? ', '.\Illuminate\Support\Str::before($a, ',') : '' }}</dd></div>
                </dl>
            </aside>
        </div>
    </div>
</x-layouts.app>
