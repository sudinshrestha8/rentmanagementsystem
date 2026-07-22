@props([
    'status',
])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $label = $status instanceof \App\Enums\PropertyStatus
        ? $status->label()
        : ucfirst(strtolower($value));

    $classes = match ($value) {
        'ACTIVE' => 'bg-success/10 text-success ring-success/20',
        'INACTIVE' => 'bg-slate-100 text-slate-600 ring-slate-200',
        default => 'bg-slate-100 text-slate-600 ring-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$classes}"]) }}>
    <span @class([
        'h-1.5 w-1.5 rounded-full',
        'bg-success' => $value === 'ACTIVE',
        'bg-slate-400' => $value !== 'ACTIVE',
    ])></span>
    {{ $label }}
</span>
