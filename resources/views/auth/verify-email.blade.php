<x-guest-layout>
    <x-auth-card
        title="Verify your email"
        description="We've sent a verification link to your inbox. Click it to activate your RentFlow account."
    >
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-primary-100 bg-primary-50 p-4">
            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-600 text-white">
                <x-icon name="mail-check" class="h-5 w-5" />
            </span>
            <p class="text-sm leading-relaxed text-slate-600">
                {{ __("Didn't receive it? Check your spam folder, or resend the verification email below.") }}
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-5 flex items-center gap-2 rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm font-medium text-success">
                <x-icon name="check-circle" class="h-4 w-4 shrink-0" />
                <span>{{ __('A new verification link has been sent to your email address.') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <x-auth-button loadingText="Sending…">
                {{ __('Resend verification email') }}
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
            </x-auth-button>
        </form>

        <x-slot name="footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 font-semibold text-slate-500 transition-colors hover:text-slate-700">
                    <x-icon name="log-out" class="h-4 w-4" />
                    {{ __('Sign out') }}
                </button>
            </form>
        </x-slot>
    </x-auth-card>
</x-guest-layout>
