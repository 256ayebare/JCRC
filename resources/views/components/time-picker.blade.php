@props([
    'picker',
    'baseUrl',
    'slotUrl' => null,  // closure(Slot): string — slots become links; otherwise radio inputs named starts_at
    'current' => null,  // start time of the appointment being moved, shown as unavailable
])
@php
    $query = fn (array $params) => $baseUrl.'?'.http_build_query($params);
    $selectedSlots = $picker->selectedSlots();
@endphp

<div class="jc-panel" data-slot-picker>
    @isset($heading)
        <div class="jc-panel-head">{{ $heading }}</div>
    @endisset

    <div class="row g-4">
        <div class="col-md-6">
            <h3 class="jc-label">Select Date</h3>
            <div class="jc-cal">
                <div class="jc-cal-head">
                    @if ($picker->previousMonth)
                        <a href="{{ $query(['month' => $picker->previousMonth->format('Y-m')]) }}" class="jc-cal-nav" aria-label="Previous month"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
                    @else
                        <span class="jc-cal-nav disabled" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                    @endif
                    <h4 id="calendar-heading">{{ $picker->month->format('F Y') }}</h4>
                    @if ($picker->nextMonth)
                        <a href="{{ $query(['month' => $picker->nextMonth->format('Y-m')]) }}" class="jc-cal-nav" aria-label="Next month"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                    @else
                        <span class="jc-cal-nav disabled" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                    @endif
                </div>
                <table class="table table-borderless calendar mb-0" aria-labelledby="calendar-heading">
                    <thead>
                        <tr>
                            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                                <th scope="col">{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($picker->weeks() as $week)
                            <tr>
                                @foreach ($week as $day)
                                    <td>
                                        @if ($day)
                                            @php($key = $day->toDateString())
                                            @if ($picker->hasAvailability($key))
                                                <a href="{{ $query(['month' => $picker->month->format('Y-m'), 'date' => $key]) }}"
                                                   @class(['day', 'selected' => $picker->selected === $key, 'today' => $day->isToday()])
                                                   @if ($picker->selected === $key) aria-current="date" @endif
                                                   aria-label="{{ $day->format('l j F') }}, times available">{{ $day->day }}</a>
                                            @elseif ($picker->days->has($key))
                                                <span class="day full" title="Fully booked"><span aria-hidden="true">{{ $day->day }}</span><span class="visually-hidden">{{ $day->format('j F') }}, fully booked</span></span>
                                            @else
                                                <span @class(['day', 'today' => $day->isToday()])><span aria-hidden="true">{{ $day->day }}</span><span class="visually-hidden">{{ $day->format('j F') }}, not available</span></span>
                                            @endif
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="small text-muted mt-2 mb-0">Highlighted dates have free times. Dates beyond the booking window, closures and days without opening hours cannot be selected.</p>
        </div>

        <div class="col-md-6">
            <h3 class="jc-label">Available Time Slots</h3>
            @if (! $picker->selected)
                <div class="jc-empty-slots">
                    <i class="bi bi-calendar-x" aria-hidden="true"></i>
                    <p class="fw-semibold mb-1">No free times this month</p>
                    @if ($picker->nextMonth)
                        <a href="{{ $query(['month' => $picker->nextMonth->format('Y-m')]) }}">Check {{ $picker->nextMonth->format('F') }}</a>
                    @else
                        <span class="small text-muted">There are no free times within the current booking window.</span>
                    @endif
                </div>
            @else
                <fieldset>
                    <legend class="jc-slots-legend">Available times on {{ \Carbon\CarbonImmutable::parse($picker->selected)->format('l j F Y') }}</legend>
                    <div class="slot-grid">
                        @foreach ($selectedSlots as $time)
                            @php($isCurrent = $current && $time->start->equalTo($current))
                            @if (! $time->isAvailable() || $isCurrent)
                                <span class="slot is-full">
                                    {{ $time->start->format('h:i A') }}
                                    <small>{{ $isCurrent ? 'Current time' : 'Full' }}</small>
                                </span>
                            @elseif ($slotUrl)
                                <a href="{{ $slotUrl($time) }}" class="slot" data-pick data-time="{{ $time->start->format('h:i A') }}" data-date="{{ $time->start->format('D, j M Y') }}">
                                    {{ $time->start->format('h:i A') }}
                                    @if ($time->capacity > 1)<small>{{ $time->remaining() }} of {{ $time->capacity }} free</small>@endif
                                </a>
                            @else
                                @php($value = $time->start->format('Y-m-d\TH:i'))
                                <div>
                                    <input type="radio" class="btn-check" name="starts_at" id="slot-{{ $time->start->format('Hi') }}" value="{{ $value }}" @checked(old('starts_at') === $value) required>
                                    <label class="slot w-100" for="slot-{{ $time->start->format('Hi') }}">
                                        {{ $time->start->format('h:i A') }}
                                        @if ($time->capacity > 1)<small>{{ $time->remaining() }} of {{ $time->capacity }} free</small>@endif
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    @error('starts_at')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </fieldset>
            @endif
        </div>
    </div>

    {{ $slot }}
</div>
