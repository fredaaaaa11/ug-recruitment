<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewSchedule extends Model
{
    protected $fillable = [
        'posting_id', 'interview_date', 'interview_time', 'venue', 'created_by'
    ];

    protected function casts(): array
    {
        return ['interview_date' => 'date'];
    }

    public function posting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }
}