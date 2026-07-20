@props([
    'href' => null,
    'mark' => 'h-9 w-9',
    'text' => 'text-lg',
    'tone' => 'dark',
])

@php
    $wordmark = $tone === 'light' ? 'text-white' : 'text-ink';
    $tag = $href ? 'a' : 'span';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 font-bold tracking-tight transition-opacity hover:opacity-90']) }}
>
    <x-application-logo :size="$mark" />
    <span class="{{ $wordmark }} {{ $text }} font-extrabold tracking-tight">RentFlow</span>
</{{ $tag }}>
