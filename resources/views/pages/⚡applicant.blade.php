<?php

use Livewire\Component;
use App\Models\Applicant;
use App\Utilities;
use Livewire\Attributes\Url;

new class extends Component
{
    use Utilities;

    #[Url(as: 'id', except: '')]
    public string $searchID = '';
    public ?Applicant $applicant = null;

    public bool $nonExistentID = false;

    /** Show the result straight away when the ID is already in the URL. */
    public function mount()
    {
        $this->getApplicant();
    }

    public function getApplicant()
    {
        $this->searchID = trim($this->searchID);

        // Eager load both fitness relationships in one go
        $this->applicant = $this->searchID === '' ? null : Applicant::with(['skillsFitness', 'healthFitness'])
            ->byApplicantID($this->searchID)
            ->first();

        $this->nonExistentID = $this->searchID !== '' && !$this->applicant;
    }

    public function export()
    {
        if (!$this->applicant) return;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.assessment-result', [
            'applicant' => $this->applicant
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, "BPEd Assessment Result - {$this->applicant->fullName}.pdf");
    }
};
?>

<div class="mx-auto max-w-3xl space-y-4">
    <x-back-link href="/"/>

    {{-- header --}}
    <div>
        <h1 class="text-2xl font-semibold text-primary">Assessment Result</h1>
        <p class="mt-1 text-sm text-muted">Enter your Applicant ID to view your result</p>
    </div>

    {{-- search bar --}}
    <form wire:submit="getApplicant" class="flex gap-2">
        <input wire:model="searchID" type="text" inputmode="numeric" aria-label="Applicant ID" placeholder="Applicant ID (e.g., 1234)"
            class="w-full min-w-0 rounded-lg border border-muted/30 bg-white px-3 py-2.5 text-base text-primary outline-none transition placeholder:text-muted/60 focus:border-secondary/50 focus:ring-2 focus:ring-secondary/15">
        <button type="submit" wire:loading.attr="disabled" wire:target="getApplicant" class="flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg bg-secondary px-4 font-medium text-background shadow-sm transition hover:opacity-90 disabled:opacity-60">
            <span wire:loading.remove wire:target="getApplicant"><x-icons.search/></span>
            <span wire:loading.remove wire:target="getApplicant">Search</span>
            <span wire:loading wire:target="getApplicant">Searching...</span>
        </button>
    </form>

    {{-- applicant not found card --}}
    @if ($nonExistentID)
        <x-red-card headerMessage="No record found for ID: {{ $searchID }}" subheaderMessage="Please check your applicant ID and try again"/>
    @endif

    {{-- applicant result --}}
    @if ($applicant)
        @php
            $skills = $applicant->skillsFitness;
            $health = $applicant->healthFitness;
            $hasStepTest = $health?->threeMinStepBeforeResult !== null && $health?->threeMinStepAfterResult !== null;
        @endphp

        {{-- applicant name --}}
        <div class="flex items-start justify-between gap-4 rounded-xl bg-secondary p-4 text-white shadow-sm">
            <div class="min-w-0">
                <div class="text-xs text-white/70">Applicant</div>
                <div class="font-semibold wrap-anywhere">{{ $applicant->fullName }}</div>
            </div>
            <div class="max-w-2/5 shrink-0 text-right">
                <div class="text-xs text-white/70">ID</div>
                <div class="font-semibold wrap-anywhere">{{ $applicant->applicantID }}</div>
            </div>
        </div>

        {{-- BMI result --}}
        <x-section-card title="BMI Assessment">
            <x-slot:icon><x-icons.bmi size="size-5"/></x-slot:icon>
            <x-slot:aside><x-bmi-result :result="$this->getBMICategory($applicant->weight, $applicant->height)"/></x-slot:aside>
            <dl class="grid grid-cols-3 gap-2 text-center sm:gap-3">
                @foreach (['Height' => $applicant->height.' m', 'Weight' => $applicant->weight.' kg', 'BMI' => $this->getBMIValue($applicant->weight, $applicant->height)] as $label => $value)
                    <div class="rounded-lg bg-background px-2 py-3">
                        <dt class="text-xs text-muted">{{ $label }}</dt>
                        <dd class="mt-0.5 font-semibold text-primary">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-section-card>

        {{-- skills result --}}
        <x-section-card title="Skills-Related Fitness">
            <x-slot:icon><x-icons.skills size="size-5"/></x-slot:icon>
            <dl class="-my-3 divide-y divide-muted/15">
                <x-table-row label="Stick Drop Test" :score="$this->getStickDropTestResult($skills?->stickDropTestResult)"/>
                <x-table-row label="Standing Long Jump" :score="$this->getStandingLongJumpResult($skills?->standingLongJumpResult)"/>
                <x-table-row label="Hexagon Agility Test" :score="$this->getHexagonAgilityResult($skills?->hexagonAgilityResult)"/>
                <x-table-row label="40-Meter Sprint" :score="$this->get40meterSprintResult($skills?->fortyMeterSprinthResult)"/>
                <x-table-row label="Stork Balance Stand" :score="$this->getStorkBalanceResult($skills?->leftStorkBalanceStandResult, $skills?->rightStorkBalanceStandResult)"/>
                <x-table-row label="Juggling" :score="$this->getJugglingResult($skills?->jugglingResult)"/>
            </dl>
        </x-section-card>

        {{-- health result --}}
        <x-section-card title="Health-Related Fitness">
            <x-slot:icon><x-icons.health size="size-5"/></x-slot:icon>
            <dl class="-my-3 divide-y divide-muted/15">
                <x-table-row label="Push-ups" :score="$this->getPushUpResult($health?->pushUpsResult)"/>
                <x-table-row label="Sit and Reach" :score="$this->getSitAndReachResult($health?->sitAndReachResult)"/>
                <x-table-row label="3-Min Step Test" :text="$hasStepTest ? $health->threeMinStepBeforeResult.' - '.$health->threeMinStepAfterResult.' bpm' : null"/>
                <x-table-row label="Plank" :score="$this->getPlankResult($health?->plankTestResult)"/>
            </dl>
        </x-section-card>

        {{-- remarks --}}
        @if ($applicant->remarks)
            <x-section-card title="Remarks">
                <p class="whitespace-pre-line text-sm text-primary wrap-anywhere">{{ $applicant->remarks }}</p>
            </x-section-card>
        @endif

        {{-- export button --}}
        <button type="button" wire:click="export" wire:loading.attr="disabled" wire:target="export" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg py-3 font-semibold transition disabled:opacity-60 bg-secondary text-white hover:opacity-90">
            <span wire:loading.remove wire:target="export"><x-icons.export size="size-5"/></span>
            <span wire:loading.remove wire:target="export">Export Result</span>
            <span wire:loading wire:target="export">Exporting...</span>
        </button>
    @endif
</div>
