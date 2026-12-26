<?php

use Livewire\Component;
use App\Models\Applicant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Url(as: 'id', except: '')]
    public string $applicantIdSearchText = '';
    #[Url(as: 'name', except: '',)]
    public string $applicantNameSearchText = '';

    public function clearFilters()
    {
        $this->applicantIdSearchText = '';
        $this->applicantNameSearchText = '';
        $this->resetPage();
    }

    #[Computed]
    public function applicants()
    {
        return Applicant::query()
            ->with(['skillsFitness', 'healthFitness'])
            ->byApplicantID($this->applicantIdSearchText)
            ->byApplicantName($this->applicantNameSearchText)
            ->latest('timestampCreatedAt')
            ->paginate(10)
            ->withQueryString();
    }

    public function updated($propertyName)
    {
        // If any of filter properties change, reset the pagination
        if (in_array($propertyName, ['applicantIdSearchText', 'applicantNameSearchText'])) {
            $this->resetPage();
        }
    }
};
?>

<div class="flex flex-col gap-4">
    <div class="flex items-center justify-between">
        <x-back-link :href="route('home')"/>
        {{-- logout button --}}
        <a x-data="{ loading: false }" @click="loading = true" href="{{ route('logout') }}" class="flex w-fit items-center gap-1.5 rounded-lg border border-muted/30 bg-white px-3 py-2 text-sm font-medium text-primary shadow-sm transition-colors hover:bg-muted/10">
            <x-icons.logout size="size-4"/>
            <span x-show="!loading">Log out</span>
            <span x-cloak x-show="loading"><x-icons.loading size="size-5"/></span>
        </a>
    </div>

    {{-- page header --}}
    <div class="flex items-center justify-between gap-3">
        <div class="min-w-0">
            <x-page-header>Admin Dashboard</x-page-header>
            <p class="text-sm text-muted">{{ $this->applicants->total() }} {{ Str::plural('applicant', $this->applicants->total()) }}</p>
        </div>
        {{-- add applicant button --}}
        <a x-data="{ loading: false }" @click="loading = true" href="{{ route('admin-dashboard.create') }}" wire:navigate class="flex w-fit shrink-0 items-center gap-2 rounded-lg bg-secondary px-3 py-2.5 text-sm font-medium text-background shadow-sm transition hover:opacity-90">
            <x-icons.add size="size-4"/>
            <span x-show="!loading">Applicant</span>
            <span x-cloak x-show="loading"><x-icons.loading size="size-5"/></span>
        </a>
    </div>

    <x-filters.search/>

    @if ($this->applicants->count() > 0)
        <x-applicant-table :applicants="$this->applicants"/>
    @else
        <x-fillers.table-empty :isFiltered="$applicantIdSearchText !== '' || $applicantNameSearchText !== ''"/>
    @endif

    {{ $this->applicants->links(data: ['scrollTo' => false]) }}
</div>
