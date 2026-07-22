<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('properties.show', $property) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:bg-slate-50 hover:text-ink">
                <x-icon name="arrow-left" class="h-4 w-4" />
            </a>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">Edit property</h1>
                <p class="mt-1 text-sm text-muted">Update details for {{ $property->property_name }}.</p>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <x-flash />

        <x-property-form
            :property="$property"
            :action="route('properties.update', $property)"
            method="PUT"
            :types="$types"
            :statuses="$statuses"
            submit-label="Save changes"
        />
    </div>
</x-app-layout>
