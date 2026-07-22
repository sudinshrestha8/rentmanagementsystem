@props([
    'property',
])

@php
    $typeLabel = $property->property_type instanceof \App\Enums\PropertyType
        ? $property->property_type->label()
        : $property->property_type;
@endphp

<article
    {{ $attributes->merge(['class' => 'group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary-200 hover:shadow-card']) }}
    x-data="{ deleting: false }"
>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary-50 text-primary-600 transition-colors group-hover:bg-primary-600 group-hover:text-white">
                <x-icon name="building-2" class="h-5 w-5" />
            </div>
            <h3 class="truncate text-base font-semibold text-ink">
                <a href="{{ route('properties.show', $property) }}" class="hover:text-primary-700 focus:outline-none focus-visible:underline">
                    {{ $property->property_name }}
                </a>
            </h3>
            <p class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-400">{{ $typeLabel }}</p>
        </div>
        <x-status-badge :status="$property->status" />
    </div>

    <div class="mt-4 space-y-2 text-sm text-muted">
        <p class="flex items-start gap-2">
            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
            <span class="line-clamp-2">{{ $property->address }}, {{ $property->city }}</span>
        </p>
        <div class="flex items-center justify-between gap-3 pt-1">
            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                <x-icon name="layout-dashboard" class="h-3.5 w-3.5" />
                {{ $property->total_units }} {{ Str::plural('unit', $property->total_units) }}
            </span>
            <span class="text-xs text-slate-400">
                {{ $property->created_at?->format('M j, Y') }}
            </span>
        </div>
    </div>

    <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
        <a
            href="{{ route('properties.show', $property) }}"
            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            <x-icon name="eye" class="h-3.5 w-3.5" />
            View
        </a>
        <a
            href="{{ route('properties.edit', $property) }}"
            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            <x-icon name="pencil" class="h-3.5 w-3.5" />
            Edit
        </a>
        <button
            type="button"
            @click="deleting = true"
            class="inline-flex items-center justify-center rounded-xl border border-red-100 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
            aria-label="Delete property"
        >
            <x-icon name="trash-2" class="h-3.5 w-3.5" />
        </button>
    </div>

    {{-- Inline delete confirmation --}}
    <div
        x-show="deleting"
        x-cloak
        class="absolute inset-0 z-10 flex flex-col justify-end rounded-2xl bg-white/95 p-5 backdrop-blur-sm"
    >
        <p class="text-sm font-semibold text-ink">Delete this property?</p>
        <p class="mt-1 text-xs text-muted">This will soft-delete <span class="font-medium text-ink">{{ $property->property_name }}</span>. You can restore it later.</p>
        <div class="mt-4 flex gap-2">
            <button type="button" @click="deleting = false" class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </button>
            <form method="POST" action="{{ route('properties.destroy', $property) }}" class="flex-1" @submit="deleting = true">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500">
                    Delete
                </button>
            </form>
        </div>
    </div>
</article>
