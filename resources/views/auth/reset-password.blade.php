<x-guest-layout>
    <x-auth-card
        title="Reset password"
        description="Choose a new password for your account. Make it strong and memorable."
    >
        <form method="POST" action="{{ route('password.store') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-form-input
                name="email"
                label="Email address"
                type="email"
                icon="mail"
                :value="old('email', $request->email)"
                placeholder="you@example.com"
                required
                autofocus
                autocomplete="username"
            />

            <x-form-input
                name="password"
                label="New password"
                icon="lock"
                :toggle="true"
                placeholder="Enter a new password"
                required
                autocomplete="new-password"
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm new password"
                icon="lock"
                :toggle="true"
                placeholder="Re-enter your new password"
                required
                autocomplete="new-password"
            />

            <x-auth-button loadingText="Resetting…">
                {{ __('Reset password') }}
                <x-icon name="shield-check" class="h-4 w-4" />
            </x-auth-button>
        </form>
    </x-auth-card>
</x-guest-layout>
