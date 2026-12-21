@props(['title' => null])
@use('App\Support\Abilities')
@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
    $roleLabel = $user->isAdmin() ? 'Administrator' : ($user->isStaff() ? 'Scheduling staff' : 'Patient');
    $canSearch = $user->can(Abilities::APPOINTMENTS_VIEW_ALL);
@endphp
<x-layouts.base :title="$title" :body-class="'app-body'.($user->isPatient() ? ' has-tabbar' : '')">
    <div class="app-shell">
        <aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="app-sidebar" aria-label="Main navigation">
            <div class="sidebar-brand">
                <x-logo light :href="route('dashboard')" />
                <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#app-sidebar" aria-label="Close menu"></button>
            </div>

            <div class="jc-side-user">
                <span class="avatar avatar-lg" aria-hidden="true">{{ $initials }}</span>
                <span class="min-w-0">
                    <span class="jc-side-user-name">{{ $user->name }}</span>
                    <span class="jc-side-user-role">{{ $roleLabel }}</span>
                </span>
            </div>

            <nav class="sidebar-body">
                @if ($user->isPatient())
                    <ul class="side-nav">
                        <x-side-link route="patient.dashboard" icon="house">Dashboard</x-side-link>
                        <x-side-link route="patient.book" active="patient.book*" icon="calendar-plus">Book Appointment</x-side-link>
                        <x-side-link route="patient.appointments.index" active="patient.appointments.*" icon="calendar3">My Appointments</x-side-link>
                    </ul>
                @endif

                @if ($user->isAdmin() || $user->can(Abilities::APPOINTMENTS_VIEW_ALL))
                    <ul class="side-nav">
                        <li class="side-nav-label">Front desk</li>
                        @if ($user->isAdmin())
                            <x-side-link route="admin.dashboard" icon="grid">Overview</x-side-link>
                        @endif
                        @can(Abilities::APPOINTMENTS_VIEW_ALL)
                            <x-side-link route="staff.dashboard" icon="sun">Today</x-side-link>
                            <x-side-link route="staff.schedule" icon="calendar3">Schedule</x-side-link>
                            <x-side-link route="staff.appointments.index" active="staff.appointments.*" icon="list-check" :badge="$pendingCount ?: null">Appointments</x-side-link>
                        @endcan
                        @can(Abilities::REPORTS_VIEW)
                            <x-side-link route="staff.reports.index" active="staff.reports.*" icon="bar-chart">Reports</x-side-link>
                        @endcan
                    </ul>
                @endif

                @canany([Abilities::SERVICES_MANAGE, Abilities::AVAILABILITY_MANAGE, Abilities::SETTINGS_MANAGE])
                    <ul class="side-nav">
                        <li class="side-nav-label">Configuration</li>
                        @can(Abilities::SERVICES_MANAGE)
                            <x-side-link route="admin.services.index" active="admin.services.*" icon="clipboard2-pulse">Services &amp; hours</x-side-link>
                        @endcan
                        @can(Abilities::AVAILABILITY_MANAGE)
                            <x-side-link route="admin.closures.index" active="admin.closures.*" icon="calendar-x">Closures</x-side-link>
                        @endcan
                        @can(Abilities::SETTINGS_MANAGE)
                            <x-side-link route="admin.settings.edit" icon="sliders">Booking rules</x-side-link>
                            <x-side-link route="admin.facility.edit" icon="building">Facility details</x-side-link>
                        @endcan
                    </ul>
                @endcanany

                @canany([Abilities::USERS_MANAGE, Abilities::AUDIT_VIEW])
                    <ul class="side-nav">
                        <li class="side-nav-label">People &amp; security</li>
                        @can(Abilities::USERS_MANAGE)
                            <x-side-link route="admin.staff.index" active="admin.staff.*" icon="person-badge">Staff accounts</x-side-link>
                            <x-side-link route="admin.patients.index" active="admin.patients.*" icon="people">Patients</x-side-link>
                        @endcan
                        @can(Abilities::AUDIT_VIEW)
                            <x-side-link route="admin.audit.index" icon="shield-check">Audit log</x-side-link>
                        @endcan
                    </ul>
                @endcanany

                <ul class="side-nav">
                    <x-side-link route="notifications.index" active="notifications.*" icon="bell" :count="$unreadCount ?: null">Notifications</x-side-link>
                    <x-side-link route="account" icon="gear">Account Settings</x-side-link>
                </ul>

                <ul class="side-nav jc-side-signout">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Sign Out</span></button>
                        </form>
                    </li>
                </ul>
            </nav>

            <svg class="jc-side-wave" viewBox="0 0 300 220" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 150 C 80 110, 150 200, 300 60 L300 220 L0 220 Z" />
                <path d="M0 190 C 90 150, 170 220, 300 110" fill="none" />
                <path d="M0 120 C 100 90, 160 170, 300 30" fill="none" />
            </svg>
        </aside>

        <div class="app-main">
            <header class="app-topbar">
                <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#app-sidebar" aria-controls="app-sidebar" aria-label="Open menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>

                @if ($canSearch)
                    <form method="GET" action="{{ route('staff.appointments.index') }}" class="topbar-search" role="search">
                        <label for="global-search" class="visually-hidden">Search appointments</label>
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="search" id="global-search" name="q" class="form-control" placeholder="Search patient, phone or reference" value="{{ request()->routeIs('staff.appointments.index') ? request('q') : '' }}" maxlength="100">
                    </form>
                @else
                    <x-logo light :href="route('dashboard')" class="d-lg-none jc-topbar-logo" />
                    <form method="GET" action="{{ route('patient.book') }}" class="topbar-search d-none d-lg-flex" role="search">
                        <label for="global-search" class="visually-hidden">Search services</label>
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="search" id="global-search" name="q" class="form-control" placeholder="Search services, appointments..." value="{{ request()->routeIs('patient.book') ? request('q') : '' }}" maxlength="100">
                    </form>
                @endif

                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ route('notifications.index') }}" class="btn btn-icon" aria-label="Notifications{{ $unreadCount ? ', '.$unreadCount.' unread' : '' }}">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        @if ($unreadCount > 0)
                            <span class="dot-badge" aria-hidden="true">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                        @endif
                    </a>
                    <span class="jc-topbar-divider d-none d-lg-block" aria-hidden="true"></span>
                    <div class="dropdown">
                        <button class="jc-account-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                            <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                            <span class="jc-account-text d-none d-xl-block">
                                <span class="jc-account-name">{{ $user->name }}</span>
                                <span class="jc-account-role">{{ $roleLabel }}</span>
                            </span>
                            <i class="bi bi-chevron-down d-none d-lg-inline" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text"><span class="fw-semibold d-block">{{ $user->name }}</span><span class="small text-muted">{{ $user->email }}</span></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('account') }}">Account settings</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}">Public website</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Sign out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main id="main" class="app-content" tabindex="-1">
                <div class="container-app">
                    <x-flash />
                    {{ $slot }}
                </div>
            </main>

            <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-1">
                <span>&copy; {{ now()->year }} {{ $facility->name() }}</span>
                <span class="d-flex gap-3">
                    <a href="{{ route('privacy') }}">Privacy</a>
                    <a href="{{ route('terms') }}">Terms</a>
                    <a href="{{ route('contact') }}">Help</a>
                </span>
            </footer>
        </div>
    </div>

    @if ($user->isPatient())
        <nav class="jc-tabbar d-lg-none" aria-label="Quick navigation">
            <a href="{{ route('patient.dashboard') }}" @class(['active' => request()->routeIs('patient.dashboard')])><i class="bi bi-house" aria-hidden="true"></i><span>Home</span></a>
            <a href="{{ route('patient.book') }}" @class(['active' => request()->routeIs('patient.book*')])><i class="bi bi-calendar-plus" aria-hidden="true"></i><span>Book</span></a>
            <a href="{{ route('patient.appointments.index') }}" @class(['active' => request()->routeIs('patient.appointments.*')])><i class="bi bi-calendar3" aria-hidden="true"></i><span>Appointments</span></a>
            <a href="{{ route('account') }}" @class(['active' => request()->routeIs('account')])><i class="bi bi-person" aria-hidden="true"></i><span>Profile</span></a>
        </nav>
    @endif
</x-layouts.base>
