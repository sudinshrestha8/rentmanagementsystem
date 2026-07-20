<x-guest-layout>
    <x-auth-card
        title="Confirm your password"
        description="This is a secure area. Please confirm your password before continuing."
    >
        <form method="POST" action="{{ route('password.confirm') }}" x-data="{ loading: false }" @submit="loading = true" class="space-y-5">
            @csrf

            <x-form-input
                name="password"
                label="Password"
                icon="lock"
                :toggle="true"
                placeholder="Enter your password"
                required
                autofocus
                autocomplete="current-password"
            />

            <x-auth-button loadingText="Confirming…">
                {{ __('Confirm') }}
                <x-icon name="shield-check" class="h-4 w-4" />
            </x-auth-button>
        </form>
    </x-auth-card>
</x-guest-layout>
