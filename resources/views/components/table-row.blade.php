@props([
    'label',
    'score' => null, // 0 to 5, shown as a coloured rating
    'text' => null,  // shown as is, for tests without a rating
])

<div class="flex items-center justify-between gap-3 py-3 text-sm">
    <dt class="min-w-0 text-primary">{{ $label }}</dt>
    <dd class="shrink-0">
        @if ($text !== null)
            <span class="font-medium text-primary">{{ $text }}</span>
        @elseif ($score !== null)
            <x-interpretation-badge :result="$score" />
        @else
            <span class="text-xs text-muted">Not recorded</span>
        @endif
    </dd>
</div>
