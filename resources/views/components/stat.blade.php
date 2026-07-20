@props([
    'value' => 0,
    'suffix' => '',
    'prefix' => '',
    'decimals' => 0,
    'label' => '',
])

<div class="text-center">
    <div class="text-4xl font-extrabold tracking-tight text-ink sm:text-5xl">
        <span
            data-count-to="{{ $value }}"
            data-count-suffix="{{ $suffix }}"
            data-count-prefix="{{ $prefix }}"
            data-count-decimals="{{ $decimals }}"
        >{{ $prefix }}0{{ $suffix }}</span>
    </div>
    <p class="mt-2 text-sm font-medium text-muted">{{ $label }}</p>
</div>
