@php($p = $prefix ?? '')
<form method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    @if ($p !== '')<input type="hidden" name="_modal" value="login">@endif
    <x-input name="email" :id="$p.'email'" type="email" label="Email address" autocomplete="username" required :autofocus="$p === ''" />
    <x-input name="password" :id="$p.'password'" type="password" label="Password" autocomplete="current-password" required />

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="{{ $p }}remember" @checked(old('remember'))>
            <label class="form-check-label" for="{{ $p }}remember">Keep me signed in</label>
        </div>
        <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100">Sign in</button>
</form>
