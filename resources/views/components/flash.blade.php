@if (session('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        x-transition
        class="mb-6 flex items-start gap-3 rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm text-success"
        role="status"
    >
        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
        <div class="flex-1 font-medium">{{ session('success') }}</div>
        <button type="button" @click="show = false" class="rounded-lg p-0.5 hover:bg-success/10" aria-label="Dismiss">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div
        x-data="{ show: true }"
        x-show="show"
        class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        role="alert"
    >
        <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0" />
        <div class="flex-1 font-medium">{{ session('error') }}</div>
        <button type="button" @click="show = false" class="rounded-lg p-0.5 hover:bg-red-100" aria-label="Dismiss">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif
