<?php

namespace App\Livewire\Forms;

use App\Utilities;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Applicant;
use Illuminate\Support\Facades\DB;

class ApplicantForm extends Form
{
    use Utilities;

    public $applicant;

    #[Validate('required|integer|min:0|unique:applicants,applicantID', as: 'applicant ID')]
    public $applicantID;
    #[Validate('required|string|min:3|max:255')]
    public $fullName;
    #[Validate('required|numeric|min:0.5|max:3.0')]
    public $height;
    #[Validate('required|numeric|min:10|max:500')]
    public $weight;
    #[Validate('nullable|string')]
    public $remarks;

    /** Skills Fitness Results */
    #[Validate('required|numeric|min:0|max:999.99')]
    public $stickDropTestResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $standingLongJumpResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $hexagonAgilityResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $fortyMeterSprinthResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $leftStorkBalanceStandResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $rightStorkBalanceStandResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $jugglingResult;

    /** Health Fitness Results */
    #[Validate('required|integer|min:0|max:999')]
    public $pushUpsResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $sitAndReachResult;
    #[Validate('required|integer|min:0|max:999')]
    public $threeMinStepBeforeResult;
    #[Validate('required|integer|min:0|max:999')]
    public $threeMinStepAfterResult;
    #[Validate('required|numeric|min:0|max:999.99')]
    public $plankTestResult;

    public function setApplicant(Applicant $applicant)
    {
        $this->applicant = $applicant->loadMissing(['skillsFitness', 'healthFitness']);

        $this->applicantID = $this->applicant->applicantID;
        $this->fullName = $this->applicant->fullName;
        $this->height = $this->applicant->height;
        $this->weight = $this->applicant->weight;
        $this->remarks = $this->applicant->remarks;

        $skills = $this->applicant->skillsFitness;
        if ($skills) {
            $this->stickDropTestResult = $skills->stickDropTestResult;
            $this->standingLongJumpResult = $skills->standingLongJumpResult;
            $this->hexagonAgilityResult = $skills->hexagonAgilityResult;
            $this->fortyMeterSprinthResult = $skills->fortyMeterSprinthResult;
            $this->leftStorkBalanceStandResult = $skills->leftStorkBalanceStandResult;
            $this->rightStorkBalanceStandResult = $skills->rightStorkBalanceStandResult;
            $this->jugglingResult = $skills->jugglingResult;
        }

        $health = $this->applicant->healthFitness;
        if ($health) {
            $this->pushUpsResult = $health->pushUpsResult;
            $this->sitAndReachResult = $health->sitAndReachResult;
            $this->threeMinStepBeforeResult = $health->threeMinStepBeforeResult;
            $this->threeMinStepAfterResult = $health->threeMinStepAfterResult;
            $this->plankTestResult = $health->plankTestResult;
        }
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            // 1. Create the Applicant
            $applicant = Applicant::create([...$this->only('applicantID', 'fullName', 'height', 'weight'), 'remarks' => $this->remarks ?: null, 'timestampCreatedAt' => now()]);

            // 2. Create the Skills Fitness Record
            $applicant->skillsFitness()->create($this->only('stickDropTestResult', 'standingLongJumpResult', 'hexagonAgilityResult', 'fortyMeterSprinthResult',
                'leftStorkBalanceStandResult', 'rightStorkBalanceStandResult', 'jugglingResult'));

            // 3. Create the Health Fitness Record
            $applicant->healthFitness()->create($this->only('pushUpsResult', 'sitAndReachResult', 'threeMinStepBeforeResult', 'threeMinStepAfterResult', 'plankTestResult'));
        });

        $this->reset();
    }

    public function update()
    {
        $this->validate([
            'fullName' => 'required|string|min:3|max:255',
            'height' => 'required|numeric|min:0.5|max:3.0',
            'weight' => 'required|numeric|min:10|max:500',
            'remarks' => 'nullable|string',
            'stickDropTestResult' => 'required|numeric|min:0|max:999.99',
            'standingLongJumpResult' => 'required|numeric|min:0|max:999.99',
            'hexagonAgilityResult' => 'required|numeric|min:0|max:999.99',
            'fortyMeterSprinthResult' => 'required|numeric|min:0|max:999.99',
            'leftStorkBalanceStandResult' => 'required|numeric|min:0|max:999.99',
            'rightStorkBalanceStandResult' => 'required|numeric|min:0|max:999.99',
            'jugglingResult' => 'required|numeric|min:0|max:999.99',
            'pushUpsResult' => 'required|integer|min:0|max:999',
            'sitAndReachResult' => 'required|numeric|min:0|max:999.99',
            'threeMinStepBeforeResult' => 'required|integer|min:0|max:999',
            'threeMinStepAfterResult' => 'required|integer|min:0|max:999',
            'plankTestResult' => 'required|numeric|min:0|max:999.99',
        ]);
        DB::transaction(function () {
            // 1. Update the Applicant (the ID never changes)
            $this->applicant->update([...$this->only('fullName', 'height', 'weight'), 'remarks' => $this->remarks ?: null, 'timestampCreatedAt' => now()]);

            // 2. Update the Skills Fitness Record
            $this->applicant->skillsFitness()->update($this->only('stickDropTestResult', 'standingLongJumpResult', 'hexagonAgilityResult', 'fortyMeterSprinthResult',
                'leftStorkBalanceStandResult', 'rightStorkBalanceStandResult', 'jugglingResult'));

            // 3. Update the Health Fitness Record
            $this->applicant->healthFitness()->update($this->only('pushUpsResult', 'sitAndReachResult', 'threeMinStepBeforeResult', 'threeMinStepAfterResult', 'plankTestResult'));
        });
    }

    public function delete()
    {
        $this->applicant->delete();
    }
}