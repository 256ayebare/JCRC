@extends('layouts.jcrc')

@section('title', '500 — Server Error | JCRC Lubowa')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6 text-center">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <div class="display-4 fw-bold text-warning mb-2">500</div>
                <h4 class="fw-bold text-jcrc mb-2">Something Went Wrong</h4>
                <p class="text-muted mb-4">
                    An unexpected error occurred while processing your request. Please try again or contact JCRC support if the issue persists.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="btn btn-outline-secondary">
                        Go Back
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-jcrc">
                        Return Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection