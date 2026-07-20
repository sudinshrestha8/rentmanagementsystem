@props([
    'icon' => 'sparkles',
    'title' => '',
])

<div {{ $attributes->merge(['class' => 'group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary-200 hover:shadow-card']) }}>
    <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-600 transition-colors duration-300 group-hover:bg-primary-600 group-hover:text-white">
        <x-icon :name="$icon" class="h-6 w-6" />
    </div>

    <h3 class="text-lg font-semibold text-ink">{{ $title }}</h3>
    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $slot }}</p>

    <span class="mt-5 inline-flex items-center gap-1 text-sm font-medium text-primary-600 opacity-0 transition-all duration-300 group-hover:opacity-100">
        Learn more
        <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
    </span>
</div>
