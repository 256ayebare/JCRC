@props(['href' => null, 'light' => false])
@php
    $short = $facility->shortName();
    $full = $facility->name();
@endphp
<a href="{{ $href ?? route('home') }}" {{ $attributes->merge(['class' => 'jc-logo'.($light ? ' is-light' : '')]) }}>
    <svg class="jc-logo-mark" viewBox="0 0 48 48" aria-hidden="true">
        <path class="jc-logo-cross" d="M18 4h12a2 2 0 0 1 2 2v10h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H32v10a2 2 0 0 1-2 2H18a2 2 0 0 1-2-2V32H6a2 2 0 0 1-2-2V18a2 2 0 0 1 2-2h10V6a2 2 0 0 1 2-2z"/>
        <path class="jc-logo-swoosh" d="M9 33c8-1 12-6 15-11s7-9 15-9" fill="none" stroke-width="4.5" stroke-linecap="round"/>
    </svg>
    <span class="jc-logo-text">
        <span class="jc-logo-short">{{ $short }}</span>
        @if ($full !== $short)
            <span class="jc-logo-full">{{ $full }}</span>
        @endif
    </span>
</a>
