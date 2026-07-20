@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $base = 'group relative inline-flex items-center justify-center gap-2 rounded-xl font-semibold whitespace-nowrap transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 disabled:opacity-60 disabled:cursor-not-allowed';

    $sizes = [
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3.5 text-base',
    ];

    $variants = [
        'primary' => 'bg-primary-600 text-white shadow-soft hover:bg-primary-700 hover:shadow-lift hover:-translate-y-0.5 active:translate-y-0',
        'secondary' => 'bg-white text-ink border border-slate-200 shadow-soft hover:border-slate-300 hover:bg-slate-50 hover:-translate-y-0.5 active:translate-y-0',
        'white' => 'bg-white text-primary-700 shadow-soft hover:bg-primary-50 hover:-translate-y-0.5 active:translate-y-0',
        'ghost' => 'text-slate-600 hover:text-ink hover:bg-slate-100',
        'outline-light' => 'border border-white/30 text-white hover:bg-white/10 hover:-translate-y-0.5 active:translate-y-0',
    ];

    $classes = trim($base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']));
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @else type="{{ $attributes->get('type', 'button') }}" @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    {{ $slot }}
</{{ $tag }}>
