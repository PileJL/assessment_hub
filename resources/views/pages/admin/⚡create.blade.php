<?php

use Livewire\Component;
use App\Livewire\Forms\ApplicantForm;
use App\Utilities;

new class extends Component
{
    use Utilities;
    public ApplicantForm $form;

    public function save()
    {
        $this->form->save();
        $this->dispatch('show-toast', message: 'Applicant record saved successfully!');

        $url = route('admin-dashboard');
        $this->js("setTimeout(() => Livewire.navigate('{$url}'), 1000)");
    }
};
?>

<form wire:submit="save" class="mx-auto max-w-3xl space-y-4 sm:space-y-6">
    <x-back-link :href="route('admin-dashboard')"/>

    {{-- header --}}
    <div>
        <h1 class="text-xl font-bold text-primary">Add Applicant</h1>
        <p class="text-sm text-muted">Input and manage applicant assessment data</p>
        <div class="mt-4 rounded-xl border border-orange-200 bg-orange-50 px-3 py-2.5 text-xs text-orange-800">
            <span class="font-semibold">Important:</span> Remind the applicant to do a proper warm-up before the tests to prevent injuries.
        </div>
    </div>

    <x-applicant-fields :form="$form"/>

    <button type="submit" wire:loading.attr="disabled" wire:target="save" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg py-3 font-semibold transition disabled:opacity-60 bg-secondary text-white hover:opacity-90">
        <span wire:loading.remove wire:target="save"><x-icons.save size="size-5"/></span>
        <span wire:loading.remove wire:target="save">Save Record</span>
        <span wire:loading wire:target="save">Saving Record...</span>
    </button>
</form>
