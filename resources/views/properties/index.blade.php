<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">Properties</h1>
                <p class="mt-1 text-sm text-muted">Manage your rental portfolio.</p>
            </div>
            @can('create', App\Models\Property::class)
                <a
                    href="{{ route('properties.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white shadow-soft transition hover:bg-primary-700 hover:shadow-lift"
                >
                    <x-icon name="plus" class="h-4 w-4" />
                    Add property
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ loading: false }">
        <x-flash />

        {{-- Summary --}}
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-ink">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Active</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-success">{{ $summary['active'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Inactive</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-500">{{ $summary['inactive'] }}</p>
            </div>
        </div>

        {{-- Filters --}}
        <form
            method="GET"
            action="{{ route('properties.index') }}"
            @submit="loading = true"
            class="mb-8 rounded-2xl border border-slate-200 bg-white p-4 shadow-soft sm:p-5"
        >
            <div class="grid gap-3 lg:grid-cols-12">
                <div class="relative lg:col-span-4">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input
                        type="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        placeholder="Search name, address, city…"
                        class="block w-full rounded-xl border-slate-200 py-2.5 pl-10 pr-4 text-sm shadow-soft focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30"
                    >
                </div>

                <div class="lg:col-span-2">
                    <select name="status" class="block w-full rounded-xl border-slate-200 py-2.5 text-sm shadow-soft focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="type" class="block w-full rounded-xl border-slate-200 py-2.5 text-sm shadow-soft focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30">
                        <option value="">All types</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected($filters['type'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="sort" class="block w-full rounded-xl border-slate-200 py-2.5 text-sm shadow-soft focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                        <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Oldest</option>
                        <option value="alphabetical" @selected(($filters['sort'] ?? '') === 'alphabetical')>A–Z</option>
                        <option value="alphabetical_desc" @selected(($filters['sort'] ?? '') === 'alphabetical_desc')>Z–A</option>
                    </select>
                </div>

                <div class="flex gap-2 lg:col-span-2">
                    <label class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <input type="checkbox" name="trashed" value="1" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500/40" @checked(!empty($filters['trashed']))>
                        Trash
                    </label>
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-ink px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                        <span x-show="!loading">Apply</span>
                        <span x-show="loading" x-cloak class="inline-flex items-center gap-1">
                            <x-icon name="loader" class="h-3.5 w-3.5 animate-spin" />
                        </span>
                    </button>
                </div>
            </div>

            @if ($filters['search'] || $filters['status'] || $filters['type'] || !empty($filters['trashed']))
                <div class="mt-3">
                    <a href="{{ route('properties.index') }}" class="text-xs font-semibold text-primary-600 hover:text-primary-700">Clear filters</a>
                </div>
            @endif
        </form>

        {{-- Grid --}}
        @if ($properties->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-16 text-center shadow-soft">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600">
                    <x-icon name="inbox" class="h-7 w-7" />
                </div>
                <h2 class="mt-5 text-lg font-semibold text-ink">
                    @if (!empty($filters['trashed']))
                        Trash is empty
                    @elseif ($filters['search'] || $filters['status'] || $filters['type'])
                        No matching properties
                    @else
                        No properties yet
                    @endif
                </h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                    @if (!empty($filters['trashed']))
                        Soft-deleted properties will appear here.
                    @elseif ($filters['search'] || $filters['status'] || $filters['type'])
                        Try adjusting your search or filters.
                    @else
                        Create your first property to start managing tenants and leases.
                    @endif
                </p>
                @can('create', App\Models\Property::class)
                    @if (empty($filters['trashed']) && ! $filters['search'] && ! $filters['status'] && ! $filters['type'])
                        <a href="{{ route('properties.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-700">
                            <x-icon name="plus" class="h-4 w-4" />
                            Add property
                        </a>
                    @endif
                @endcan
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($properties as $property)
                    @if (!empty($filters['trashed']))
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-soft opacity-90">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-semibold text-ink">{{ $property->property_name }}</h3>
                                    <p class="mt-1 text-xs text-slate-400">Deleted {{ $property->deleted_at?->diffForHumans() }}</p>
                                </div>
                                <x-status-badge :status="$property->status" />
                            </div>
                            <p class="mt-3 line-clamp-2 text-sm text-muted">{{ $property->address }}, {{ $property->city }}</p>
                            <form method="POST" action="{{ route('properties.restore', $property->id) }}" class="mt-5">
                                @csrf
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary-600 px-3 py-2.5 text-xs font-semibold text-white hover:bg-primary-700">
                                    <x-icon name="rotate-ccw" class="h-3.5 w-3.5" />
                                    Restore
                                </button>
                            </form>
                        </article>
                    @else
                        <x-property-card :property="$property" />
                    @endif
                @endforeach
            </div>

            <div class="mt-8">
                {{ $properties->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
