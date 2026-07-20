@props([
    'title',
    'description' => null,
])

<div>
    <div class="mb-8 flex justify-center">
        <x-brand href="/" mark="h-9 w-9" text="text-xl" />
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-card sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $title }}</h1>
            @if ($description)
                <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $description }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>

    @isset($footer)
        <div class="mt-6 text-center text-sm text-muted">
            {{ $footer }}
        </div>
    @endisset
</div>
