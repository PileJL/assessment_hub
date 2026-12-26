@props(['href'])

<a x-data="{ loading: false }" @click="loading = true" href="{{ $href }}" wire:navigate
    {{ $attributes->merge(['class' => '-ml-3 flex w-fit items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-primary transition-colors hover:bg-muted/10']) }}>
    <x-icons.back size="size-3.5"/>
    <span x-show="!loading">Back</span>
    <span x-cloak x-show="loading"><x-icons.loading size="size-5"/></span>
</a>
