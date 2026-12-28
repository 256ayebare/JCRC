@extends('layouts.jcrc')

@section('title', $title)

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="fw-bold text-jcrc mb-2">{{ $title }}</h2>
            <p class="mb-1"><strong>Logged in as:</strong> {{ auth()->user()->name }}</p>
            <p class="mb-3"><strong>Role:</strong> <span class="badge bg-primary text-uppercase">{{ auth()->user()->role }}</span></p>
            <p class="text-muted mb-0">
                Authentication and role-based access control are working. We will build the full dashboard features in the next stage.
            </p>
        </div>
    </div>
</div>
@endsection