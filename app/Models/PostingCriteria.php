<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostingCriteria extends Model
{
    protected $table = 'posting_criteria';
    protected $fillable = ['posting_id', 'field', 'operator', 'value'];

    public function posting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class, 'posting_id');
    }

    public function isSatisfiedBy(ApplicantProfile $profile): bool
    {
        $actual = match ($this->field) {
            'nationality'          => $profile->nationality,
            'min_experience_years' => $profile->totalExperienceYears(),
            'education_level'      => $profile->highestEducationLevel(),
            'required_qualification' => $profile->hasQualification($this->value) ? $this->value : null,
            default                => null,
        };

        if ($actual === null) return false;

        return match ($this->operator) {
            '='        => strtolower((string)$actual) == strtolower($this->value),
            '>='       => $actual >= $this->value,
            '<='       => $actual <= $this->value,
            'contains' => str_contains(strtolower((string)$actual), strtolower($this->value)),
            default    => false,
        };
    }
}