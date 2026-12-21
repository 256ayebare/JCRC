@use('App\Support\ServiceLook')
@php
    $next = $upcoming->first();
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $address = $facility->get('facility_address');
    $place = $facility->shortName().($address ? ', '.\Illuminate\Support\Str::before($address, ',') : '');
@endphp
<x-layouts.app title="Dashboard">
    <section class="jc-welcome mb-4">
        <div class="jc-welcome-copy">
            <p class="jc-welcome-date">{{ now()->format('l j F Y') }}</p>
            <p class="jc-welcome-hello">{{ $greeting }},</p>
            <h1>{{ auth()->user()->name }}</h1>
            <p class="jc-welcome-text">Manage your appointments and healthcare visits at {{ $facility->shortName() }}.</p>
            <a href="{{ route('patient.book') }}" class="jc-book-banner">
                <i class="bi bi-calendar-plus" aria-hidden="true"></i>
                <span>
                    <span class="jc-book-banner-title">Book Appointment</span>
                    <span class="jc-book-banner-text">Choose a service, date and time</span>
                </span>
                <i class="bi bi-chevron-right jc-book-banner-go" aria-hidden="true"></i>
            </a>
        </div>
        <img src="{{ asset('images/jcrc-entrance.jpg') }}" alt="" class="jc-welcome-photo">
    </section>

    <div class="jc-tiles mb-4">
        <a href="{{ route('patient.appointments.index') }}" class="jc-tile">
            <span class="jc-tile-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
            <span class="jc-tile-label">My Appointments</span>
            <span class="jc-tile-count">{{ $upcoming->count() }} upcoming</span>
        </a>
        <a href="{{ route('patient.appointments.index', ['tab' => 'past']) }}" class="jc-tile">
            <span class="jc-tile-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
            <span class="jc-tile-label">Appointment History</span>
            <span class="jc-tile-count">{{ $attendedCount }} attended</span>
        </a>
        <a href="{{ route('notifications.index') }}" class="jc-tile">
            <span class="jc-tile-icon">
                <i class="bi bi-bell" aria-hidden="true"></i>
                @if ($unreadCount > 0)<span class="jc-tile-dot" aria-hidden="true"></span>@endif
            </span>
            <span class="jc-tile-label">Notifications</span>
            <span class="jc-tile-count">{{ $unreadCount }} unread</span>
        </a>
        <a href="{{ route('account') }}" class="jc-tile">
            <span class="jc-tile-icon"><i class="bi bi-person" aria-hidden="true"></i></span>
            <span class="jc-tile-label">My Profile</span>
            <span class="jc-tile-count">Account settings</span>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="jc-panel mb-4">
                <h2 class="jc-card-title">My Next Appointment</h2>
                @if ($next)
                    @php($look = ServiceLook::for($next->service))
                    <a href="{{ route('patient.appointments.show', $next) }}" class="jc-next">
                        <x-service-icon :icon="$look['icon']" />
                        <span class="jc-next-body">
                            <span class="jc-next-title">{{ $next->service->name }}</span>
                            <span><i class="bi bi-calendar3" aria-hidden="true"></i>{{ $next->starts_at->format('D, j M Y') }}</span>
                            <span><i class="bi bi-clock" aria-hidden="true"></i>{{ $next->starts_at->format('h:i A') }} <span class="text-muted">({{ $next->starts_at->diffForHumans() }})</span></span>
                            <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $place }}</span>
                        </span>
                        <span class="jc-next-side">
                            <x-status-badge :status="$next->status" />
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </span>
                    </a>

                    <h2 class="jc-card-title mt-4">Quick Actions</h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <a href="{{ route('patient.appointments.reschedule', $next) }}" class="jc-quick is-green"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span>Reschedule Appointment</span></a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('patient.appointments.show', $next) }}#cancel" class="jc-quick is-rose"><i class="bi bi-x-circle" aria-hidden="true"></i><span>Cancel Appointment</span></a>
                        </div>
                    </div>
                    @if ($pendingCount > 0)
                        <p class="small text-muted mt-3 mb-0"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>{{ $pendingCount }} {{ Str::plural('request', $pendingCount) }} awaiting confirmation by staff.</p>
                    @endif
                @else
                    <x-empty-state icon="calendar" title="You have no upcoming appointments">
                        <a href="{{ route('patient.book') }}" class="btn btn-primary btn-sm mt-2">Book an appointment</a>
                    </x-empty-state>
                @endif
            </div>

            @if ($upcoming->count() > 1)
                <div class="jc-panel p-0">
                    <div class="card-header">
                        <span>Upcoming appointments</span>
                        <a href="{{ route('patient.appointments.index', ['tab' => 'past']) }}" class="small">Past appointments</a>
                    </div>
                    @foreach ($upcoming as $appointment)
                        <x-appointment-row :appointment="$appointment" :href="route('patient.appointments.show', $appointment)" />
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <div class="jc-panel p-0">
                <div class="card-header">
                    <span>New notifications</span>
                    <a href="{{ route('notifications.index') }}" class="small">View all</a>
                </div>
                @forelse ($notifications as $notification)
                    <div class="jc-notif">
                        <span class="jc-notif-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                        <div>
                            <div class="fw-semibold">{{ $notification->data['title'] ?? 'Update' }}</div>
                            <div class="text-muted small">{{ $notification->data['message'] ?? '' }}</div>
                            <div class="text-muted small mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bell" title="You're all caught up" />
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
