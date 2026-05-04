<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestSchedule extends Model
{
    protected $fillable = [
        'posting_id', 'test_date', 'test_time', 'venue', 'platform', 'created_by'
    ];

    protected function casts(): array
    {
        return ['test_date' => 'date'];
    }

    public function posting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }
}