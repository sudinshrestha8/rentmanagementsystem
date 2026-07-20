@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-1.5 space-y-1 text-sm text-red-600']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-1.5">
                <x-icon name="x" class="mt-0.5 h-3.5 w-3.5 shrink-0" stroke="2.5" />
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
