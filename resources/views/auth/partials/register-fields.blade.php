@php($p = $prefix ?? '')
<form method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    @if ($p !== '')<input type="hidden" name="_modal" value="register">@endif
    <div class="row">
        <div class="col-sm-6">
            <x-input name="name" :id="$p.'name'" label="Full name" autocomplete="name" required :autofocus="$p === ''" />
        </div>
        <div class="col-sm-6">
            <x-input name="date_of_birth" :id="$p.'date_of_birth'" type="date" label="Date of birth" autocomplete="bday" data-datepicker data-start-year="{{ now()->year - 30 }}" required max="{{ now()->subDay()->toDateString() }}" help="Helps staff confirm your identity." />
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <x-input name="email" :id="$p.'email'" type="email" label="Email address" autocomplete="email" required />
        </div>
        <div class="col-sm-6">
            <x-input name="phone" :id="$p.'phone'" type="tel" label="Phone number" autocomplete="tel" required help="For example 0772 123456." />
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <x-input name="password" :id="$p.'password'" type="password" label="Password" autocomplete="new-password" required help="At least 8 characters, with letters and numbers." />
        </div>
        <div class="col-sm-6">
            <x-input name="password_confirmation" :id="$p.'password_confirmation'" type="password" label="Confirm password" autocomplete="new-password" required />
        </div>
    </div>

    <div class="form-check mb-3">
        <input @class(['form-check-input', 'is-invalid' => $errors->has('privacy_consent')]) type="checkbox" name="privacy_consent" id="{{ $p }}privacy_consent" value="1" @checked(old('privacy_consent')) required>
        <label class="form-check-label" for="{{ $p }}privacy_consent">
            I have read the <a href="{{ route('privacy') }}" target="_blank" rel="noopener">privacy notice</a> and agree to my details being used to manage my appointments.
        </label>
        @error('privacy_consent')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary w-100">Create account</button>
</form>
