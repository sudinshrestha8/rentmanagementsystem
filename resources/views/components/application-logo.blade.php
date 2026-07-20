@props([
    'size' => 'h-10 w-10',
])

<span {{ $attributes->merge(['class' => "relative inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 text-white shadow-glow {$size}"]) }}>
    <span class="absolute inset-0 rounded-xl bg-white/10"></span>
    <x-icon name="building-2" class="relative h-[55%] w-[55%]" stroke="2.2" />
</span>
