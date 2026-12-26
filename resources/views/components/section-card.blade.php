@props(['title'])

{{-- White card with a title. Optional slots: "icon" before the title, "aside" on the right of it. --}}
<section {{ $attributes->merge(['class' => 'flex w-full flex-col gap-4 rounded-xl border border-muted/20 bg-white p-4 shadow-sm sm:p-6']) }}>
    <div class="flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-2.5">
            @isset($icon)
                <span class="shrink-0 rounded-lg bg-green/10 p-1.5 text-green">{{ $icon }}</span>
            @endisset
            <h2 class="font-semibold text-primary">{{ $title }}</h2>
        </div>
        {{ $aside ?? '' }}
    </div>

    {{ $slot }}
</section>
