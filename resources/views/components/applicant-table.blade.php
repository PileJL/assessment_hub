@props(['applicants'])

<div class="overflow-hidden rounded-xl border border-muted/20 bg-white shadow-sm">
    {{-- phones: one tappable row per applicant --}}
    <ul class="divide-y divide-muted/15 sm:hidden">
        @foreach ($applicants as $applicant)
            <li wire:key="row-{{ $applicant->applicantID }}">
                <a href="{{ route('admin-dashboard.edit', $applicant->applicantID) }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 active:bg-muted/10">
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-medium text-primary">{{ $applicant->fullName }}</div>
                        <div class="mt-0.5 flex flex-wrap gap-x-2 text-xs text-muted">
                            <span>ID {{ $applicant->applicantID }}</span>
                            <span>{{ $applicant->timestampCreatedAt->format('M d, Y, h:i A') }}</span>
                        </div>
                    </div>
                    <x-icons.chevron-right size="size-4 shrink-0 text-muted/60"/>
                </a>
            </li>
        @endforeach
    </ul>

    {{-- larger screens: table (fixed layout, so long names are cut off instead of widening the page) --}}
    <table class="hidden w-full table-fixed border-collapse text-left sm:table">
        <thead class="bg-primary text-background">
            <tr>
                <x-table-head class="w-48">Applicant ID</x-table-head>
                <x-table-head>Name</x-table-head>
                <x-table-head class="w-56">Datetime (GMT+8)</x-table-head>
            </tr>
        </thead>
        <tbody class="divide-y divide-muted/15">
            @foreach ($applicants as $applicant)
                <tr wire:key="{{ $applicant->applicantID }}" class="relative transition-colors hover:bg-muted/10">
                    <x-table-data>
                        <a href="{{ route('admin-dashboard.edit', $applicant->applicantID) }}" wire:navigate
                            class="font-medium text-primary after:absolute after:inset-0">{{ $applicant->applicantID }}</a>
                    </x-table-data>
                    <x-table-data class="truncate text-primary" title="{{ $applicant->fullName }}">{{ $applicant->fullName }}</x-table-data>
                    <x-table-data class="whitespace-nowrap text-xs text-muted">{{ $applicant->timestampCreatedAt->format('M d, Y | h:i:s A') }}</x-table-data>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
