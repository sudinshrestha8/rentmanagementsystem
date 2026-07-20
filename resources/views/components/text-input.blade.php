@props(['disabled' => false])

<input
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'block w-full rounded-xl border-slate-200 bg-white text-ink placeholder:text-slate-400 shadow-soft transition duration-150 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30 disabled:opacity-60',
    ]) }}
>
