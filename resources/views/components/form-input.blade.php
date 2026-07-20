@props([
    'name',
    'label' => null,
    'type' => 'text',
    'icon' => null,
    'value' => null,
    'toggle' => false,
])

<div class="space-y-1.5">
    @if ($label)
        <x-input-label :for="$name" :value="$label" />
    @endif

    <div class="group relative" @if ($toggle) x-data="{ show: false }" @endif>
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 transition-colors duration-150 group-focus-within:text-primary-600">
                <x-icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif

        <input
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($toggle) :type="show ? 'text' : 'password'" @else type="{{ $type }}" @endif
            value="{{ $value }}"
            {{ $attributes->merge([
                'class' => 'block w-full rounded-xl border-slate-200 bg-white text-ink placeholder:text-slate-400 shadow-soft transition duration-150 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30 '
                    . ($icon ? 'pl-11 ' : 'pl-4 ')
                    . ($toggle ? 'pr-11 ' : 'pr-4 ')
                    . 'py-2.5',
            ]) }}
        >

        @if ($toggle)
            <button
                type="button"
                @click="show = !show"
                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition-colors hover:text-slate-600 focus:outline-none"
                :aria-label="show ? 'Hide password' : 'Show password'"
                tabindex="-1"
            >
                <x-icon name="eye" class="h-5 w-5" x-show="!show" />
                <x-icon name="eye-off" class="h-5 w-5" x-show="show" x-cloak />
            </button>
        @endif
    </div>

    <x-input-error :messages="$errors->get($name)" />
</div>
