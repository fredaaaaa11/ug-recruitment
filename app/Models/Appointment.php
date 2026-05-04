<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
    'application_id', 'generated_staff_id',
    'appointed_by', 'appointed_at', 'accepted_at',
    'temp_pin', 'medical_requested_at',
    'assumption_letter_path', 'assumption_uploaded_at',
    'biographical_activated', 'service_record_created',
    'department', 'supervisor', 'salary_scale',
    'salary_notch', 'employment_details_set',
    'ug_email', 'ug_temp_password', 'ug_email_created_at',
];

    protected function casts(): array
    {
        return [
            'appointed_at'           => 'datetime',
            'accepted_at'            => 'datetime',
            'medical_requested_at'   => 'datetime',
            'assumption_uploaded_at' => 'datetime',
            'biographical_activated' => 'boolean',
            'service_record_created' => 'boolean',
            'employment_details_set'  => 'boolean',
            'ug_email_created_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function appointedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'appointed_by');
    }

    public static function generateStaffId(): string
    {
        do {
            $id = 'UG' . date('Y') . str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (self::where('generated_staff_id', $id)->exists());
        return $id;
    }
}