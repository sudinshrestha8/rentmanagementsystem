<x-guest-layout>
    <x-auth-card
        title="Welcome back"
        description="Sign in to your RentFlow account to manage your properties."
    >
        <x-auth-session-status class="mb-5" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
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

            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <x-input-label for="password" :value="__('Password')" />
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-medium text-primary-600 transition-colors hover:text-primary-700">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>
                <x-form-input
                    name="password"
                    icon="lock"
                    :toggle="true"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                />
            </div>

            <label for="remember_me" class="flex cursor-pointer items-center gap-2.5 select-none">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-primary-600 shadow-sm transition focus:ring-2 focus:ring-primary-500/40">
                <span class="text-sm text-slate-600">{{ __('Remember me for 30 days') }}</span>
            </label>

            <x-auth-button loadingText="Signing in…">
                {{ __('Sign in') }}
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
            </x-auth-button>
        </form>

        <x-slot name="footer">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}" class="font-semibold text-primary-600 transition-colors hover:text-primary-700">
                {{ __('Create one') }}
            </a>
        </x-slot>
    </x-auth-card>
</x-guest-layout>
