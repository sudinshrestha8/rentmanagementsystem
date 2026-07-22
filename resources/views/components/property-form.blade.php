@props([
    'property' => null,
    'types' => [],
    'statuses' => [],
    'action',
    'method' => 'POST',
    'submitLabel' => 'Save property',
])

@php
    $isEdit = $property !== null;
@endphp

<form
    method="POST"
    action="{{ $action }}"
    x-data="{ loading: false }"
    @submit="loading = true"
    class="space-y-8"
    novalidate
>
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-ink">Basic information</h2>
            <p class="mt-1 text-sm text-muted">Name, type, and status for this property.</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="property_name" value="Property name" />
                <x-text-input
                    id="property_name"
                    name="property_name"
                    type="text"
                    class="mt-1.5 block w-full"
                    :value="old('property_name', $property?->property_name)"
                    maxlength="100"
                    required
                    autofocus
                    placeholder="e.g. Himalaya Apartments"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('property_name')" />
            </div>

            <div>
                <x-input-label for="property_type" value="Property type" />
                <select
                    id="property_type"
                    name="property_type"
                    required
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white text-ink shadow-soft transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30"
                >
                    <option value="" disabled @selected(old('property_type', $property?->property_type?->value) === null)>Select type</option>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('property_type', $property?->property_type?->value) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-1.5" :messages="$errors->get('property_type')" />
            </div>

            <div>
                <x-input-label for="status" value="Status" />
                <select
                    id="status"
                    name="status"
                    required
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white text-ink shadow-soft transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30"
                >
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $property?->status?->value ?? 'ACTIVE') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-1.5" :messages="$errors->get('status')" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="description" value="Description" />
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="1000"
                    placeholder="Optional notes about the property…"
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white text-ink shadow-soft transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30"
                >{{ old('description', $property?->description) }}</textarea>
                <x-input-error class="mt-1.5" :messages="$errors->get('description')" />
            </div>

            <div>
                <x-input-label for="total_units" value="Total units" />
                <x-text-input
                    id="total_units"
                    name="total_units"
                    type="number"
                    min="0"
                    max="10000"
                    class="mt-1.5 block w-full"
                    :value="old('total_units', $property?->total_units ?? 0)"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('total_units')" />
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-ink">Location</h2>
            <p class="mt-1 text-sm text-muted">Where this property is located. Country defaults to Nepal.</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="address" value="Address" />
                <x-text-input
                    id="address"
                    name="address"
                    type="text"
                    class="mt-1.5 block w-full"
                    :value="old('address', $property?->address)"
                    required
                    placeholder="Street address"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('address')" />
            </div>

            <div>
                <x-input-label for="city" value="City" />
                <x-text-input
                    id="city"
                    name="city"
                    type="text"
                    class="mt-1.5 block w-full"
                    :value="old('city', $property?->city)"
                    required
                    placeholder="Kathmandu"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('city')" />
            </div>

            <div>
                <x-input-label for="state" value="State / Province" />
                <x-text-input
                    id="state"
                    name="state"
                    type="text"
                    class="mt-1.5 block w-full"
                    :value="old('state', $property?->state)"
                    placeholder="Bagmati Pradesh"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('state')" />
            </div>

            <div>
                <x-input-label for="country" value="Country" />
                <x-text-input
                    id="country"
                    name="country"
                    type="text"
                    class="mt-1.5 block w-full"
                    :value="old('country', $property?->country ?? 'Nepal')"
                    placeholder="Nepal"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('country')" />
            </div>

            <div>
                <x-input-label for="postal_code" value="Postal code" />
                <x-text-input
                    id="postal_code"
                    name="postal_code"
                    type="text"
                    class="mt-1.5 block w-full"
                    :value="old('postal_code', $property?->postal_code)"
                    placeholder="44600"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('postal_code')" />
            </div>

            <div>
                <x-input-label for="latitude" value="Latitude (optional)" />
                <x-text-input
                    id="latitude"
                    name="latitude"
                    type="number"
                    step="any"
                    class="mt-1.5 block w-full"
                    :value="old('latitude', $property?->latitude)"
                    placeholder="27.7172"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('latitude')" />
            </div>

            <div>
                <x-input-label for="longitude" value="Longitude (optional)" />
                <x-text-input
                    id="longitude"
                    name="longitude"
                    type="number"
                    step="any"
                    class="mt-1.5 block w-full"
                    :value="old('longitude', $property?->longitude)"
                    placeholder="85.3240"
                />
                <x-input-error class="mt-1.5" :messages="$errors->get('longitude')" />
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse items-stretch justify-between gap-3 sm:flex-row sm:items-center">
        <a href="{{ $isEdit ? route('properties.show', $property) : route('properties.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-ink">
            Cancel
        </a>

        <button
            type="submit"
            :disabled="loading"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white shadow-soft transition-all hover:bg-primary-700 hover:shadow-lift focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-80"
        >
            <span x-show="!loading" class="inline-flex items-center gap-2">
                {{ $submitLabel }}
                <x-icon name="check" class="h-4 w-4" />
            </span>
            <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                <x-icon name="loader" class="h-4 w-4 animate-spin" />
                Saving…
            </span>
        </button>
    </div>
</form>
