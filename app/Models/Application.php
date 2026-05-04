<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class Application extends Model
{
    protected $fillable = [
        'applicant_profile_id', 'posting_id', 'status', 'updated_by', 'applied_at',
    ];

    protected function casts(): array
    {
        return ['applied_at' => 'datetime'];
    }

    public function applicantProfile(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class);
    }

    public function posting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    

public function interviewScores(): HasMany
{
    return $this->hasMany(InterviewScore::class);
}

public function averageScore(): ?float
{
    return $this->interviewScores()->avg('score');
}

public function appointment(): HasOne
{
    return $this->hasOne(Appointment::class);
}
}