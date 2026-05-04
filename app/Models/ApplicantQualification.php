<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantQualification extends Model
{
    protected $fillable = [
        'applicant_profile_id', 'qualification', 'date_obtained', 'awarding_institution'
    ];

    protected function casts(): array
    {
        return ['date_obtained' => 'date'];
    }
}