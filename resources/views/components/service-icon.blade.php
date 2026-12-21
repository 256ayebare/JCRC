@props(['icon'])
<span {{ $attributes->merge(['class' => 'svc-icon']) }} aria-hidden="true">
    @if ($icon === 'stethoscope')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3H4v5a5 5 0 0 0 10 0V3h-1"/><path d="M9 13v2a5 5 0 0 0 10 0v-2"/><circle cx="19" cy="11" r="2"/></svg>
    @else
        <i class="bi bi-{{ $icon }}"></i>
    @endif
</span>
