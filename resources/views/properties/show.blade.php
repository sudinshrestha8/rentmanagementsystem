@php
    $typeLabel = $property->property_type instanceof \App\Enums\PropertyType
        ? $property->property_type->label()
        : $property->property_type;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-3">
                <a href="{{ route('properties.index') }}" class="mt-0.5 inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:bg-slate-50 hover:text-ink">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">{{ $property->property_name }}</h1>
                        <x-status-badge :status="$property->status" />
                    </div>
                    <p class="mt-1 text-sm text-muted">{{ $typeLabel }} · Added {{ $property->created_at?->format('M j, Y') }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2" x-data="{ deleting: false }">
                @can('update', $property)
                    <a href="{{ route('properties.edit', $property) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-soft transition hover:bg-slate-50">
                        <x-icon name="pencil" class="h-4 w-4" />
                        Edit
                    </a>
                @endcan

                @can('delete', $property)
                    <button type="button" @click="deleting = true" class="inline-flex items-center gap-2 rounded-xl border border-red-100 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                        <x-icon name="trash-2" class="h-4 w-4" />
                        Delete
                    </button>

                    <div
                        x-show="deleting"
                        x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4"
                        @keydown.escape.window="deleting = false"
                    >
                        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-lift" @click.outside="deleting = false">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                                <x-icon name="trash-2" class="h-6 w-6" />
                            </div>
                            <h2 class="mt-4 text-lg font-semibold text-ink">Delete property?</h2>
                            <p class="mt-2 text-sm text-muted">
                                <span class="font-medium text-ink">{{ $property->property_name }}</span> will be soft-deleted.
                                You can restore it from the trash later.
                            </p>
                            <div class="mt-6 flex justify-end gap-2">
                                <button type="button" @click="deleting = false" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                    Cancel
                                </button>
                                <form method="POST" action="{{ route('properties.destroy', $property) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500">
                                        Confirm delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <x-flash />

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-400">Overview</h2>
                    <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Property type</dt>
                            <dd class="mt-1 text-sm font-semibold text-ink">{{ $typeLabel }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Total units</dt>
                            <dd class="mt-1 text-sm font-semibold text-ink">{{ $property->total_units }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-slate-400">Description</dt>
                            <dd class="mt-1 text-sm leading-relaxed text-slate-700">
                                {{ $property->description ?: 'No description provided.' }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-400">Location</h2>
                    <div class="mt-5 flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                            <x-icon name="map-pin" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $property->full_address }}</p>
                            @if ($property->latitude && $property->longitude)
                                <p class="mt-1 text-xs text-slate-400">
                                    Coordinates: {{ $property->latitude }}, {{ $property->longitude }}
                                </p>
                            @endif
                        </div>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-soft">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-400">Details</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-400">Status</dt>
                            <dd><x-status-badge :status="$property->status" /></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-400">Created</dt>
                            <dd class="font-medium text-ink">{{ $property->created_at?->format('M j, Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-400">Updated</dt>
                            <dd class="font-medium text-ink">{{ $property->updated_at?->format('M j, Y') }}</dd>
                        </div>
                        @if ($property->relationLoaded('units'))
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-400">Linked units</dt>
                                <dd class="font-medium text-ink">{{ $property->units->count() }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
