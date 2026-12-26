<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Builder;

#[Table(
    name: 'applicants',
    key: 'applicantID',
    keyType: 'int',
    incrementing: false,
    timestamps: false,
)]
#[Guarded([''])]
class Applicant extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicantFactory> */
    use HasFactory;

    protected $casts = [
        'timestampCreatedAt' => 'datetime',
        'height' => 'float',
        'weight' => 'float',
    ];

    public function skillsFitness()
    {
        return $this->hasOne(SkillsFitness::class, 'applicantID', 'applicantID');
    }

    public function healthFitness()
    {
        return $this->hasOne(HealthFitness::class, 'applicantID', 'applicantID');
    }

    /**
     * Text that is not a valid ID matches nothing; Postgres would otherwise throw an error.
     */
    public function scopeByApplicantID(Builder $query, ?string $applicantID)
    {
        $applicantID = trim($applicantID ?? '');
        if ($applicantID === '') return $query;

        $id = filter_var(ltrim($applicantID, '0') ?: '0', FILTER_VALIDATE_INT);

        return $id === false ? $query->whereRaw('1 = 0') : $query->where('applicantID', $id);
    }

    public function scopeByApplicantName(Builder $query, ?string $fullName)
    {
        return $query->when($fullName, function (Builder $q) use ($fullName) {
            $q->whereLike('fullName', '%' . trim($fullName) . '%');
        });
    }
}
