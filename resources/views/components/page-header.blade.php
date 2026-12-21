@props(['title', 'subtitle' => null, 'back' => null, 'backLabel' => 'Back', 'crumb' => null])
<div class="page-header">
    <div class="jc-crumbs">
        <nav aria-label="Breadcrumb">
            <ol>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li aria-current="page">{{ $crumb ?? $title }}</li>
            </ol>
        </nav>
        @if ($back)
            <a href="{{ $back }}" class="page-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> {{ $backLabel }}</a>
        @endif
    </div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <h1>{{ $title }}</h1>
            @if ($subtitle)
                <p>{{ $subtitle }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
