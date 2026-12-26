@props([
    'label',
    'propertyName',
    'type' => 'text',
    'placeholder' => '',
    'inputmode' => null,
    'readonly' => false,
    'result' => null
])

<div {{ $attributes->merge(['class' => 'w-full min-w-0']) }}>
    <div class="flex min-h-5 items-center justify-between gap-2">
        <label for="{{ $propertyName }}" class="text-xs font-medium tracking-wide text-primary">{{ $label }}</label>
        @if ($result !== null) <x-interpretation-badge :result="$result" /> @endif
    </div>
    {{-- 16px text on phones: iOS zooms the page when a smaller input is focused --}}
    <input id="{{ $propertyName }}" wire:model.live.debounce.300ms="{{ $propertyName }}" type="{{ $type }}" placeholder="{{ $placeholder }}"
        @if ($inputmode) inputmode="{{ $inputmode }}" @endif @if ($readonly) readonly @endif
        @class([
            'mt-1.5 w-full rounded-lg border border-muted/30 px-3 py-2 text-base text-primary outline-none transition placeholder:text-muted/60 focus:border-secondary/50 focus:ring-2 focus:ring-secondary/15 sm:text-sm',
            'bg-background' => ! $readonly,
            'cursor-not-allowed bg-muted/10 text-muted' => $readonly,
        ])>
    {{-- Validation Error Message --}}
    @error($propertyName)
        <span class="mt-1 block text-xs tracking-tight text-red-600">{{ $message }}</span>
    @enderror
</div>
