<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class JobPosting extends Model
{
    protected $fillable = [
        'title', 'department', 'description',
        'responsibilities', 'status', 'deadline', 'created_by',
    ];

    protected function casts(): array
    {
        return ['deadline' => 'date'];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'posting_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function testSchedule(): HasOne
    {
        return $this->hasOne(TestSchedule::class, 'posting_id');
    }

    public function interviewSchedule(): HasOne
    {
        return $this->hasOne(InterviewSchedule::class, 'posting_id');
    }

    public function criteria(): HasMany
{
    return $this->hasMany(PostingCriteria::class, 'posting_id');
}

public function isEligible(ApplicantProfile $profile): bool
{
    if ($this->criteria->isEmpty()) return true;

    foreach ($this->criteria as $criterion) {
        if (!$criterion->isSatisfiedBy($profile)) {
            return false;
        }
    }
    return true;
}
}