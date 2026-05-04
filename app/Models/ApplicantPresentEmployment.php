<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantPresentEmployment extends Model
{
    protected $table = 'applicant_present_employment';
    protected $fillable = [
        'applicant_profile_id', 'date_employed',
        'employer_name', 'employer_address', 'position', 'salary',
    ];

    protected function casts(): array
    {
        return ['date_employed' => 'date'];
    }
}