<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class ApplicantProfile extends Model
{
    protected $fillable = [
        'user_id', 'title', 'surname', 'first_name', 'former_name',
        'address', 'phone', 'date_of_birth', 'place_of_birth',
        'nationality', 'hometown', 'marital_status', 'spouse_name',
        'additional_info',
    ];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date'];
    }

    public function applications(): HasMany
{
    return $this->hasMany(\App\Models\Application::class);
}

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(ApplicantChild::class);
    }

    public function education(): HasMany
    {
        return $this->hasMany(ApplicantEducation::class)->orderBy('from_date');
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(ApplicantQualification::class)->orderBy('date_obtained');
    }

    public function employmentHistory(): HasMany
    {
        return $this->hasMany(ApplicantEmploymentHistory::class)->orderBy('from_date');
    }

    public function presentEmployment(): HasOne
    {
        return $this->hasOne(ApplicantPresentEmployment::class);
    }

    public function referees(): HasMany
    {
        return $this->hasMany(ApplicantReferee::class)->orderBy('order_no');
    }

    public function fullName(): string
    {
        return "{$this->title} {$this->first_name} {$this->surname}";
    }


    public function totalExperienceYears(): float
{
    return $this->employmentHistory->sum(function ($job) {
        $to = $job->to_date ?? now();
        return $job->from_date->diffInYears($to);
    });
}

public function highestEducationLevel(): int
{
    $levels = ['Primary' => 1, 'Secondary' => 2, 'Tertiary' => 3, 'Other' => 0];
    return $this->education->map(fn($e) => $levels[$e->level] ?? 0)->max() ?? 0;
}

public function hasQualification(string $value): bool
{
    return $this->qualifications
        ->contains(fn($q) => str_contains(strtolower($q->qualification), strtolower($value)));
}
}