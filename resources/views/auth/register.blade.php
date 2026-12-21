<x-auth-card title="Create a patient account" subtitle="You will use this account to request and manage appointments." wide>
    @include('auth.partials.register-fields')

    <x-slot:footer>
        Already registered? <a href="{{ route('login') }}">Sign in</a>
    </x-slot:footer>
</x-auth-card>
