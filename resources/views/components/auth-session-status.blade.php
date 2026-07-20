@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'flex items-center gap-2 rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm font-medium text-success']) }}>
        <x-icon name="check-circle" class="h-4 w-4 shrink-0" />
        <span>{{ $status }}</span>
    </div>
@endif
