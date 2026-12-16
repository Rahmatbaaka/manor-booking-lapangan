<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'provider_name',
    'account_number',
    'account_holder_name',
    'is_active',
])]
class PaymentMethod extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all bookings that used this payment method.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'payment_method_id');
    }
}
