@use('App\Support\ServiceLook')
@php
    $q = trim((string) request('q'));
    $shown = $q === '' ? $services : $services->filter(fn ($s) => str_contains(mb_strtolower($s->name.' '.$s->description), mb_strtolower($q)));
@endphp
<x-layouts.app title="Book an appointment">
    @include('patient.book.steps', ['current' => 1])

    <div class="jc-panel">
        <div class="jc-panel-head d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex gap-3 align-items-center">
                <span class="jc-head-icon" aria-hidden="true"><i class="bi bi-clipboard2-pulse"></i></span>
                <div>
                    <h2>Select a Service</h2>
                    <p>Choose the service you would like to book.</p>
                </div>
            </div>
            @if ($services->count() > 1)
                <form method="GET" action="{{ route('patient.book') }}" class="jc-search" role="search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label for="book-search" class="visually-hidden">Search for a service</label>
                    <input type="search" id="book-search" name="q" value="{{ $q }}" class="form-control" placeholder="Search for a service..." data-filter="[data-service-card]">
                </form>
            @endif
        </div>

        <div class="row g-3">
            @forelse ($shown as $service)
                @php($look = ServiceLook::for($service))
                <div class="col-xl-6" data-service-card data-search="{{ mb_strtolower($service->name.' '.$service->description) }}">
                    <article class="jc-svc-card is-compact">
                        <div class="jc-svc-body">
                            <div class="d-flex gap-3 align-items-start">
                                <x-service-icon :icon="$look['icon']" />
                                <div class="min-w-0">
                                    <h3>{{ $service->name }}</h3>
                                    <p>{{ $service->description }}</p>
                                </div>
                            </div>
                            <div class="jc-svc-meta">
                                <span><i class="bi bi-hourglass-split" aria-hidden="true"></i>{{ $service->duration_minutes }} minutes</span>
                                @if ($hours = ServiceLook::hours($service->loadMissing('availabilityWindows')))
                                    <span><i class="bi bi-clock" aria-hidden="true"></i>{{ $hours }}</span>
                                @endif
                            </div>
                            <a href="{{ route('patient.book.slots', $service) }}" class="btn btn-primary jc-btn-wide stretched-link">
                                <i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Choose a time<i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                                <span class="visually-hidden"> for {{ $service->name }}</span>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    @if ($q !== '' && $services->isNotEmpty())
                        <x-empty-state icon="search" title="No services match “{{ $q }}”">
                            <a href="{{ route('patient.book') }}">Show all services</a>
                        </x-empty-state>
                    @else
                        <x-empty-state icon="calendar-x" title="No services are open for booking right now">
                            Please try again later or contact the facility.
                        </x-empty-state>
                    @endif
                </div>
            @endforelse
        </div>
        <p class="text-muted text-center mt-3 mb-0 d-none" data-filter-empty="[data-service-card]">No services match your search.</p>
    </div>
</x-layouts.app>
