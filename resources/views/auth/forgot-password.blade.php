<x-guest-layout>
    <x-auth-card
        title="Forgot password?"
        description="No problem. Enter your email and we'll send you a secure reset link."
    >
        <x-auth-session-status class="mb-5" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
            @csrf

            <x-form-input
                name="email"
                label="Email address"
                type="email"
                icon="mail"
                :value="old('email')"
                placeholder="you@example.com"
                required
                autofocus
                autocomplete="username"
            />

            <x-auth-button loadingText="Sending link…">
                {{ __('Email password reset link') }}
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
            </x-auth-button>
        </form>

        <x-slot name="footer">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-primary-600 transition-colors hover:text-primary-700">
                <x-icon name="arrow-right" class="h-4 w-4 rotate-180" />
                {{ __('Back to sign in') }}
            </a>
        </x-slot>
    </x-auth-card>
</x-guest-layout>
