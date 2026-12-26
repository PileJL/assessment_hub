<?php

use Livewire\Component;
use App\Livewire\Forms\ApplicantForm;
use App\Models\Applicant;
use App\Utilities;

new class extends Component
{
    use Utilities;
    public ApplicantForm $form;

    public function mount(Applicant $applicant)
    {
        $this->form->setApplicant($applicant->loadMissing(['skillsFitness', 'healthFitness']));
    }

    public function update()
    {
        $this->form->update();
        // Dispatch event to the browser
        $this->dispatch('show-toast', message: 'Applicant record updated successfully!');
    }

    public function delete()
    {
        $this->form->delete();
        $this->redirectRoute('admin-dashboard');
    }
};
?>

<div class="mx-auto max-w-3xl">
    <form wire:submit="update" class="space-y-4 sm:space-y-6">
        <x-back-link :href="route('admin-dashboard')"/>

        {{-- header --}}
        <div>
            <h1 class="text-xl font-bold text-primary">Update Applicant</h1>
            <p class="text-sm text-muted">Input and manage applicant assessment data</p>
        </div>

        <x-applicant-fields :form="$form" editing/>

        {{-- update button --}}
        <button type="submit" wire:loading.attr="disabled" wire:target="update" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg py-3 font-semibold transition disabled:opacity-60 bg-secondary text-white hover:opacity-90">
            <span wire:loading.remove wire:target="update"><x-icons.save size="size-5"/></span>
            <span wire:loading.remove wire:target="update">Update Record</span>
            <span wire:loading wire:target="update">Updating Record...</span>
        </button>
    </form>
    {{-- delete with confirmation --}}
    <div x-data="{ confirmDelete: false }">
        <button type="button" @click="confirmDelete = true" wire:loading.attr="disabled" wire:target="delete" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg py-3 font-semibold transition disabled:opacity-60 mt-3 border border-red/40 bg-white text-red-600 hover:bg-red/5">
            <span wire:loading.remove wire:target="delete"><x-icons.delete/></span>
            <span wire:loading.remove wire:target="delete">Delete Record</span>
            <span wire:loading wire:target="delete">Deleting Record...</span>
        </button>

        <!-- Confirmation Modal -->
        <div x-show="confirmDelete" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50">
            <div @click.away="confirmDelete = false" class="bg-white rounded-xl border border-muted/30 shadow-xl max-w-sm w-full mx-4 p-6 space-y-5">
                <div>
                    <div class="text-red font-bold text-xl text-center">Delete this record?</div>
                    <p class="text-muted text-sm mt-2 text-center">This action is permanent and cannot be undone.</p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="confirmDelete = false" class="flex-1 font-semibold text-primary text-md rounded-lg border border-muted/30 py-2.5 hover:bg-background transition-colors">
                        Cancel
                    </button>
                    <button type="button" wire:click="delete" @click="confirmDelete = false" wire:loading.attr="disabled" class="flex-1 font-semibold text-white text-md rounded-lg bg-red py-2.5 hover:cursor-pointer flex gap-2 items-center justify-center transition-colors">
                        <span wire:loading.remove>Yes, Delete It</span>
                        <span wire:loading>Deleting...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>