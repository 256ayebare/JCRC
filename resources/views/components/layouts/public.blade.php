@props(['title' => null])
@php
    $phone = $facility->get('facility_phone');
    $email = $facility->get('facility_email');
    $address = $facility->get('facility_address');
    $hours = $facility->get('facility_reception_hours');
    $place = $facility->name().($facility->shortName() !== $facility->name() ? ' ('.$facility->shortName().')' : '').($address ? ', '.$address : '');
@endphp
<x-layouts.base :title="$title" body-class="site-body">
    @php
        $emergencyPhone = $facility->get('facility_emergency_phone');
        $ticker = array_values(array_filter([
            ['geo-alt', $place],
            $hours ? ['clock', 'Reception: '.$hours] : null,
            $phone ? ['telephone', 'Call us: '.$phone] : null,
            $email ? ['envelope', 'Email: '.$email] : null,
            ['calendar-check', 'Book, reschedule or cancel online, any time of day'],
            ['hourglass-split', 'Please arrive 15 minutes before your appointment'],
            ['person-vcard', 'Bring a form of identification to your visit'],
            ['shield-lock', 'Your details are private and never shared'],
            ['exclamation-triangle', 'This service is not for emergencies'.($emergencyPhone ? ': call '.$emergencyPhone : ', go to the nearest health facility')],
        ]));
    @endphp
    <div class="jc-topbar" role="region" aria-label="Clinic information">
        <div class="jc-ticker">
            @foreach ([false, true] as $copy)
                <ul class="jc-ticker-list" @if ($copy) aria-hidden="true" @endif>
                    @foreach ($ticker as [$icon, $text])
                        <li><i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ $text }}</li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>

    <header class="site-header jc-header">
        <nav class="navbar navbar-expand-lg" aria-label="Main">
            <div class="container">
                <x-logo class="me-4" />
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#public-nav" aria-controls="public-nav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="public-nav">
                    <ul class="navbar-nav mx-auto">
                        <x-nav-link route="home">Home</x-nav-link>
                        <x-nav-link route="services">Services</x-nav-link>
                        <x-nav-link route="about">About Us</x-nav-link>
                        <x-nav-link route="contact">Contact Us</x-nav-link>
                    </ul>
                    <div class="d-flex gap-2 py-3 py-lg-0">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="bi bi-grid me-2" aria-hidden="true"></i>Open my dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#login-modal"><i class="bi bi-person me-2" aria-hidden="true"></i>Sign In</a>
                            <a href="{{ route('register') }}" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#register-modal"><i class="bi bi-person-plus me-2" aria-hidden="true"></i>Create Account</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="main" tabindex="-1">
        @if (session()->hasAny(['success', 'error', 'status']))
            <div class="container pt-4">
                <x-flash />
            </div>
        @endif
        {{ $slot }}
    </main>

    <footer class="site-footer jc-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <x-logo light class="mb-3" />
                    <p class="mb-0 pe-lg-5">
                        {{ $facility->get('facility_about') ?? 'Book, reschedule and track your clinic appointments online.' }}
                    </p>
                </div>
                <div class="col-6 col-lg-2">
                    <h2>Patients</h2>
                    <ul>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        @guest
                            <li><a href="{{ route('register') }}" data-bs-toggle="modal" data-bs-target="#register-modal">Create account</a></li>
                            <li><a href="{{ route('login') }}" data-bs-toggle="modal" data-bs-target="#login-modal">Sign in</a></li>
                        @endguest
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2>Information</h2>
                    <ul>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy notice</a></li>
                        <li><a href="{{ route('terms') }}">Terms of use</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h2>Contact</h2>
                    <ul class="jc-footer-contact">
                        <li><i class="bi bi-hospital" aria-hidden="true"></i>{{ $facility->name() }}</li>
                        @if ($address)
                            <li><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $address }}</li>
                        @endif
                        @if ($hours)
                            <li><i class="bi bi-clock" aria-hidden="true"></i>{{ $hours }}</li>
                        @endif
                        @if ($phone)
                            <li><i class="bi bi-telephone" aria-hidden="true"></i><a href="{{ $facility->telLink($phone) }}">{{ $phone }}</a></li>
                        @endif
                        @if ($email)
                            <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                        @endif
                        <li><i class="bi bi-chat-dots" aria-hidden="true"></i><a href="{{ route('contact') }}">Contact and help</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>&copy; {{ now()->year }} {{ $facility->name() }}</span>
                <span>Online booking does not replace emergency care.</span>
            </div>
        </div>
    </footer>

    @guest
        @include('auth.partials.modals')
    @endguest
</x-layouts.base>
