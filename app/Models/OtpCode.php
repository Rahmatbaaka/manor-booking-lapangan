<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'email',
    'purpose',
    'otp_hash',
    'expires_at',
    'used_at',
])]
class OtpCode extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /**
     * Determine whether the OTP code has passed its expiration timestamp.
     */
    public function is_expired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Determine whether the OTP code has already been consumed.
     */
    public function is_used(): bool
    {
        return $this->used_at !== null;
    }
}
