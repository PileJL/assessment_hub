<div class="flex w-full items-center gap-3 rounded-lg border border-muted/30 bg-white px-3 text-primary shadow-sm transition focus-within:border-secondary/50 focus-within:ring-2 focus-within:ring-secondary/15 sm:max-w-md">
    <span class="shrink-0 text-muted"><x-icons.search/></span>
    <input type="text" inputmode="numeric" aria-label="Search by applicant ID" placeholder="Search ID"
        wire:model.live.debounce="applicantIdSearchText"
        class="w-2/5 min-w-0 py-2.5 text-base outline-none placeholder:text-muted/60 sm:text-sm">
    <span class="h-5 w-px shrink-0 bg-muted/30"></span>
    <input type="text" aria-label="Search by applicant name" placeholder="Search name"
        wire:model.live.debounce="applicantNameSearchText"
        class="w-3/5 min-w-0 py-2.5 text-base outline-none placeholder:text-muted/60 sm:text-sm">
</div>
