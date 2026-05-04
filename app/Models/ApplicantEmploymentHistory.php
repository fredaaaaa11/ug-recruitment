<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantEmploymentHistory extends Model
{
protected $table = 'applicant_employment_history';

    protected $fillable = [
        'applicant_profile_id', 'from_date', 'to_date',
        'employer_name', 'employer_address', 'position', 'salary',
    ];

    protected function casts(): array
    {
        return ['from_date' => 'date', 'to_date' => 'date'];
    }
}