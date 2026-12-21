@php
    $steps = [
        ['Select Service', 'Service', 'clipboard2-pulse'],
        ['Choose Date & Time', 'Date & Time', 'calendar-plus'],
        ['Review & Confirm', 'Review', 'file-earmark-text'],
        ['Done', 'Done', 'check-lg'],
    ];
@endphp
<div class="jc-book-head">
    <nav class="jc-crumbs" aria-label="Breadcrumb">
        <ol>
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li aria-current="page">Book Appointment</li>
        </ol>
    </nav>
    <h1 class="jc-title">Book Appointment</h1>
    <p class="jc-subtitle">Schedule your visit at {{ $facility->shortName() }} in a few simple steps.</p>
</div>
<ol class="jc-stepper" aria-label="Booking progress">
    @foreach ($steps as $i => [$label, $short, $icon])
        @php($n = $i + 1)
        <li @class(['done' => $n < $current || ($n === 4 && $current === 4), 'current' => $n === $current]) @if ($n === $current) aria-current="step" @endif>
            <span class="jc-step-dot" aria-hidden="true">
                <i class="bi bi-{{ $n < $current || $current === 4 ? 'check-lg' : $icon }}"></i>
            </span>
            <span class="jc-step-label"><span class="d-none d-sm-inline">{{ $label }}</span><span class="d-sm-none">{{ $short }}</span></span>
        </li>
    @endforeach
</ol>
