<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantChild extends Model
{
    protected $fillable = ['applicant_profile_id', 'name', 'date_of_birth'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date'];
    }
}