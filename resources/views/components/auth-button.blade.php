@props([
    'loadingText' => 'Please wait…',
])

<button
    type="submit"
    :disabled="loading"
    {{ $attributes->merge([
        'class' => 'group relative inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary-600 px-5 py-3 text-sm font-semibold text-white shadow-soft transition-all duration-200 hover:bg-primary-700 hover:shadow-lift focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-90',
    ]) }}
>
    <span x-show="!loading" class="inline-flex items-center gap-2">
        {{ $slot }}
    </span>
    <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
        </svg>
        {{ $loadingText }}
    </span>
</button>
