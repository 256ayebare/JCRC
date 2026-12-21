<x-auth-card title="Sign in">
    @include('auth.partials.login-fields')

    <x-slot:footer>
        New patient? <a href="{{ route('register') }}">Create an account</a>
    </x-slot:footer>
</x-auth-card>
