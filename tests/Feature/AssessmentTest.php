<?php

use App\Models\Applicant;
use App\Models\User;
use App\Utilities;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function makeApplicant(array $applicant = [], array $skills = [], array $health = []): Applicant
{
    $record = Applicant::create($applicant + [
        'applicantID' => 1001, 'fullName' => 'Maria Santos', 'height' => 1.6, 'weight' => 55, 'timestampCreatedAt' => now(),
    ]);
    $record->skillsFitness()->create($skills + [
        'stickDropTestResult' => 8, 'standingLongJumpResult' => 180, 'hexagonAgilityResult' => 9, 'fortyMeterSprinthResult' => 6.5,
        'leftStorkBalanceStandResult' => 90, 'rightStorkBalanceStandResult' => 100, 'jugglingResult' => 25,
    ]);
    $record->healthFitness()->create($health + [
        'pushUpsResult' => 12, 'sitAndReachResult' => 48, 'threeMinStepBeforeResult' => 78, 'threeMinStepAfterResult' => 118, 'plankTestResult' => 40,
    ]);

    return $record;
}

$rater = new class
{
    use Utilities;
};

test('results are rated without gaps', function (string $method, array $expected) use ($rater) {
    foreach ($expected as $result => $rating) {
        expect($rater->$method((string) $result))->toBe($rating, "$method($result)");
    }
    expect($rater->$method(''))->toBeNull()->and($rater->$method(null))->toBeNull();
})->with([
    ['getPushUpResult', ['0' => 0, '8' => 1, '9' => 2, '16' => 2, '17' => 3, '25' => 4, '33' => 5]],
    ['getStickDropTestResult', ['2.4' => 5, '3' => 4, '10.16' => 4, '11' => 3, '19' => 2, '26' => 1, '30.48' => 1, '31' => 0]],
    ['getHexagonAgilityResult', ['5' => 5, '5.5' => 4, '10.5' => 3, '20' => 2, '22' => 1, '25' => 1]],
    ['get40meterSprintResult', ['4.5' => 5, '4.55' => 4, '5.95' => 3, '7.05' => 2, '8.15' => 1]],
    ['getStandingLongJumpResult', ['54' => 0, '55' => 1, '100.5' => 1, '150.5' => 3, '200.5' => 4, '201' => 5]],
    ['getSitAndReachResult', ['0' => 1, '15.95' => 1, '60.95' => 4, '61' => 5]],
    ['getPlankResult', ['0' => 0, '45.5' => 3, '50.5' => 4, '51' => 5]],
    ['getJugglingResult', ['0' => 0, '10.5' => 1, '40.5' => 4, '41' => 5]],
]);

test('stork balance uses the average of both feet and bmi has no gaps', function () use ($rater) {
    expect($rater->getStorkBalanceResult(120, 121))->toBe(3)
        ->and($rater->getStorkBalanceResult(200, 200))->toBe(5)
        ->and($rater->getStorkBalanceResult(50, ''))->toBeNull()
        ->and($rater->getBMICategory(24.95, 1))->toBe('Normal')
        ->and($rater->getBMICategory(29.95, 1))->toBe('Overweight')
        ->and($rater->getBMICategory('', 1.7))->toBe('Unknown');
});

test('applicants see every result, including juggling', function () {
    makeApplicant();

    Livewire::test('pages::applicant')
        ->set('searchID', ' 1001 ')->call('getApplicant')
        ->assertSee('Maria Santos')->assertSee('Juggling')->assertSee('78 - 118 bpm')
        ->call('export')->assertFileDownloaded('BPEd Assessment Result - Maria Santos.pdf');

    $this->get('/applicant?id=1001')->assertOk()->assertSee('Maria Santos');

    expect(view('pdf.assessment-result', ['applicant' => Applicant::first()])->render())->toContain('Juggling');
});

test('missing results are shown as not recorded', function () {
    makeApplicant(skills: ['jugglingResult' => null]);

    $this->get('/applicant?id=1001')->assertOk()->assertSee('Not recorded');
    expect(view('pdf.assessment-result', ['applicant' => Applicant::first()])->render())->toContain('Not recorded');
});

test('unknown and invalid ids show the not found message', function (string $id) {
    makeApplicant();

    $this->get('/applicant?id='.$id)->assertOk()->assertSee('No record found');
})->with(['999', 'abc', '99999999999999999999999']);

test('admins can add, edit and delete an applicant', function () {
    $this->actingAs(User::factory()->create());

    $form = Livewire::test('pages::admin.create');
    foreach ([
        'applicantID' => '77', 'fullName' => 'Leo Tan', 'height' => '1.7', 'weight' => '65', 'stickDropTestResult' => '8',
        'standingLongJumpResult' => '180', 'hexagonAgilityResult' => '9', 'fortyMeterSprinthResult' => '6.5',
        'leftStorkBalanceStandResult' => '90', 'rightStorkBalanceStandResult' => '100', 'jugglingResult' => '25', 'pushUpsResult' => '12',
        'sitAndReachResult' => '48', 'threeMinStepBeforeResult' => '78', 'threeMinStepAfterResult' => '118', 'plankTestResult' => '40',
    ] as $field => $value) {
        $form->set("form.$field", $value);
    }
    $form->set('form.plankTestResult', '1000')->call('save')->assertHasErrors('form.plankTestResult')
        ->set('form.plankTestResult', '40')->call('save')->assertHasNoErrors(); // remarks are optional

    expect(Applicant::find(77))->remarks->toBeNull()->skillsFitness->jugglingResult->toBe(25.0);

    Livewire::test('pages::admin.edit', ['applicant' => 77])
        ->set('form.weight', '')->assertHasErrors('form.weight') // clearing a field must not crash the page
        ->set('form.weight', '70')->set('form.remarks', 'Good job')
        ->call('update')->assertHasNoErrors();
    expect(Applicant::find(77))->weight->toBe(70.0)->remarks->toBe('Good job');

    Livewire::test('pages::admin.edit', ['applicant' => 77])->call('delete')->assertRedirect(route('admin-dashboard'));
    expect(Applicant::count())->toBe(0);
});

test('the dashboard lists and filters applicants', function () {
    makeApplicant();
    makeApplicant(['applicantID' => 1002, 'fullName' => 'Ramon Reyes']);

    $this->get(route('admin-dashboard'))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get(route('admin-dashboard'))->assertOk()->assertSee('2 applicants');

    Livewire::test('pages::admin.index')
        ->set('applicantNameSearchText', 'maria')->assertSee('Maria Santos')->assertDontSee('Ramon Reyes')
        ->set('applicantNameSearchText', '')->set('applicantIdSearchText', '1002')->assertSee('Ramon Reyes')->assertDontSee('Maria Santos')
        ->set('applicantIdSearchText', 'abc')->assertSee('No applicants found');
});
