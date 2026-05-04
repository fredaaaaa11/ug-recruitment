<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{

public function applicantProfile(): HasOne
{
    return $this->hasOne(ApplicantProfile::class);
}
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'staff_id', 'pin', 'is_active',
    ];

    protected $hidden = ['password', 'pin', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'  => 'hashed',
            
            'is_active' => 'boolean',
            'pin_changed' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['rps', 'head_rps']);
    }

    public function isHeadRps(): bool
    {
        return $this->role === 'head_rps';
    }

    public function bankDetail(): HasOne
{
    return $this->hasOne(BankDetail::class);
}
}