<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantReferee extends Model
{
    protected $fillable = [
        'applicant_profile_id', 'name', 'address', 'order_no'
    ];
}