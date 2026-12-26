@props(['form', 'editing' => false])

{{-- Fields shared by the Add and Update applicant pages. $form is an ApplicantForm. --}}
@php
    $row = 'flex flex-col gap-4 md:flex-row';
    $stork = $form->getStorkBalanceResult($form->leftStorkBalanceStandResult, $form->rightStorkBalanceStandResult);
    $bmi = $form->getBMICategory($form->weight, $form->height);
@endphp

<x-section-card title="Applicant">
    <x-slot:icon><x-icons.clipboard size="size-5"/></x-slot:icon>
    <div class="{{ $row }}">
        <x-label-input label="Applicant ID" propertyName="form.applicantID" inputmode="numeric" placeholder="12345" :readonly="$editing" />
        <x-label-input label="Full Name" propertyName="form.fullName" placeholder="Juan Dela Cruz" />
    </div>
</x-section-card>

<x-section-card title="BMI">
    <x-slot:icon><x-icons.bmi size="size-5"/></x-slot:icon>
    @if ($bmi !== 'Unknown')
        <x-slot:aside><x-bmi-result :result="$bmi"/></x-slot:aside>
    @endif
    <div class="flex gap-4">
        <x-label-input label="Height (m)" propertyName="form.height" inputmode="decimal" placeholder="1.70" />
        <x-label-input label="Weight (kg)" propertyName="form.weight" inputmode="decimal" placeholder="60" />
    </div>
</x-section-card>

<x-section-card title="Skills-Related Fitness">
    <x-slot:icon><x-icons.skills size="size-5"/></x-slot:icon>
    <div class="{{ $row }}">
        <x-label-input label="Stick Drop Test (cm)" propertyName="form.stickDropTestResult" inputmode="decimal" placeholder="0.0" :result="$form->getStickDropTestResult($form->stickDropTestResult)" />
        <x-label-input label="Standing Long Jump (cm)" propertyName="form.standingLongJumpResult" inputmode="decimal" placeholder="0.0" :result="$form->getStandingLongJumpResult($form->standingLongJumpResult)" />
    </div>
    <div class="{{ $row }}">
        <x-label-input label="Hexagon Agility Test (sec)" propertyName="form.hexagonAgilityResult" inputmode="decimal" placeholder="0.0" :result="$form->getHexagonAgilityResult($form->hexagonAgilityResult)" />
        <x-label-input label="40-Meter Sprint (sec)" propertyName="form.fortyMeterSprinthResult" inputmode="decimal" placeholder="0.0" :result="$form->get40meterSprintResult($form->fortyMeterSprinthResult)" />
    </div>
    <fieldset class="rounded-lg border border-muted/20 p-3">
        <div class="mb-2 flex min-h-5 items-center justify-between gap-2">
            <span class="text-xs font-semibold tracking-wide text-primary">Stork Balance Stand Test (sec)</span>
            @if ($stork !== null) <x-interpretation-badge :result="$stork" /> @endif
        </div>
        <div class="flex gap-4">
            <x-label-input label="Left Foot" propertyName="form.leftStorkBalanceStandResult" inputmode="decimal" placeholder="0.0" />
            <x-label-input label="Right Foot" propertyName="form.rightStorkBalanceStandResult" inputmode="decimal" placeholder="0.0" />
        </div>
    </fieldset>
    <x-label-input label="Juggling (sec)" propertyName="form.jugglingResult" inputmode="decimal" placeholder="0.0" :result="$form->getJugglingResult($form->jugglingResult)" />
</x-section-card>

<x-section-card title="Health-Related Fitness">
    <x-slot:icon><x-icons.health size="size-5"/></x-slot:icon>
    <div class="{{ $row }}">
        <x-label-input label="Push-ups (reps)" propertyName="form.pushUpsResult" inputmode="numeric" placeholder="0" :result="$form->getPushUpResult($form->pushUpsResult)" />
        <x-label-input label="Sit and Reach (cm)" propertyName="form.sitAndReachResult" inputmode="decimal" placeholder="0.0" :result="$form->getSitAndReachResult($form->sitAndReachResult)" />
    </div>
    <fieldset class="rounded-lg border border-muted/20 p-3">
        <div class="mb-2 text-xs font-semibold tracking-wide text-primary">3-Min Step Test (bpm)</div>
        <div class="flex gap-4">
            <x-label-input label="Before" propertyName="form.threeMinStepBeforeResult" inputmode="numeric" placeholder="0" />
            <x-label-input label="After" propertyName="form.threeMinStepAfterResult" inputmode="numeric" placeholder="0" />
        </div>
    </fieldset>
    <x-label-input label="Plank (sec)" propertyName="form.plankTestResult" inputmode="decimal" placeholder="0.0" :result="$form->getPlankResult($form->plankTestResult)" />
</x-section-card>

<x-section-card title="Remarks">
    <x-slot:aside><span class="text-xs text-muted">Optional</span></x-slot:aside>
    <div>
        <textarea wire:model="form.remarks" aria-label="Remarks" rows="4" placeholder="Enter remarks..."
            class="w-full rounded-lg border border-muted/30 bg-background px-3 py-2 text-base text-primary outline-none transition placeholder:text-muted/60 focus:border-secondary/50 focus:ring-2 focus:ring-secondary/15 sm:text-sm"></textarea>
        @error('form.remarks')
            <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
        @enderror
    </div>
</x-section-card>
