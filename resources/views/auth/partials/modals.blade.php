{{-- Sign-in and sign-up pop-ups on the public website, styled like the full sign-in page.
     The /login and /register pages still work on their own. --}}
@php($reopen = $errors->any() ? old('_modal') : null)

@foreach (['login' => 'modal-lg', 'register' => 'modal-xl'] as $which => $size)
    <div class="modal fade jc-auth-modal" id="{{ $which }}-modal" tabindex="-1" aria-labelledby="{{ $which }}-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down {{ $size }}">
            <div class="modal-content jc-auth-split">
                <aside class="jc-modal-aside" aria-hidden="true">
                    <img class="jc-modal-aside-photo" src="{{ asset('images/jcrc-entrance.jpg') }}" alt="" width="810" height="1080">
                    <x-logo light tabindex="-1" />
                    <div class="jc-modal-aside-body">
                        <h2>Your clinic appointments, in one place.</h2>
                        <ul>
                            <li><i class="bi bi-calendar-check"></i><span>See the times that are actually free and request one in a few steps.</span></li>
                            <li><i class="bi bi-bell"></i><span>Get notified as soon as staff confirm or change your appointment.</span></li>
                            <li><i class="bi bi-arrow-repeat"></i><span>Reschedule or cancel online without phoning reception.</span></li>
                        </ul>
                    </div>
                    <div class="jc-modal-aside-foot">
                        <span><i class="bi bi-geo-alt me-1"></i>{{ $facility->name() }}</span>
                    </div>
                </aside>

                <div class="jc-modal-main">
                    <div class="jc-modal-top">
                        <x-logo class="d-lg-none" />
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    @if ($which === 'login')
                        <h2 class="jc-auth-modal-title" id="login-modal-title">Sign in</h2>
                        <p class="jc-auth-modal-sub">Welcome back. Sign in to book and manage your appointments.</p>
                        @if ($reopen === 'login')<x-flash />@endif
                        @include('auth.partials.login-fields', ['prefix' => 'm-login-'])
                        <p class="jc-auth-modal-foot">New patient? <a href="{{ route('register') }}" data-bs-toggle="modal" data-bs-target="#register-modal">Create an account</a></p>
                    @else
                        <h2 class="jc-auth-modal-title" id="register-modal-title">Create a patient account</h2>
                        <p class="jc-auth-modal-sub">You will use this account to request and manage appointments.</p>
                        @include('auth.partials.register-fields', ['prefix' => 'm-register-'])
                        <p class="jc-auth-modal-foot">Already registered? <a href="{{ route('login') }}" data-bs-toggle="modal" data-bs-target="#login-modal">Sign in</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endforeach

@if (in_array($reopen, ['login', 'register'], true))
    <div hidden data-open-modal="#{{ $reopen }}-modal"></div>
@endif
