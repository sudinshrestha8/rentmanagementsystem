<x-guest-layout>
    <x-auth-card
        title="Create your account"
        description="Start managing your rental properties in minutes — no card required."
    >
        <form method="POST" action="{{ route('register') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
            @csrf

            <x-form-input
                name="name"
                label="Full name"
                type="text"
                icon="user"
                :value="old('name')"
                placeholder="Jane Cooper"
                required
                autofocus
                autocomplete="name"
            />

            <x-form-input
                name="email"
                label="Email address"
                type="email"
                icon="mail"
                :value="old('email')"
                placeholder="you@example.com"
                required
                autocomplete="username"
            />

            <x-form-input
                name="password"
                label="Password"
                icon="lock"
                :toggle="true"
                placeholder="Create a password"
                required
                autocomplete="new-password"
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm password"
                icon="lock"
                :toggle="true"
                placeholder="Re-enter your password"
                required
                autocomplete="new-password"
            />

            <x-auth-button loadingText="Creating account…">
                {{ __('Create account') }}
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
            </x-auth-button>

            <p class="text-center text-xs leading-relaxed text-slate-400">
                By creating an account you agree to our
                <a href="#" class="font-medium text-slate-500 hover:text-slate-700">Terms</a> and
                <a href="#" class="font-medium text-slate-500 hover:text-slate-700">Privacy Policy</a>.
            </p>
        </form>

        <x-slot name="footer">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}" class="font-semibold text-primary-600 transition-colors hover:text-primary-700">
                {{ __('Sign in') }}
            </a>
        </x-slot>
    </x-auth-card>
</x-guest-layout>
