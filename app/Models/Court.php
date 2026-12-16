<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'sport_category_id',
    'court_name',
    'hourly_rate',
    'facilities',
    'image_path',
    'status',
])]
class Court extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hourly_rate' => 'integer',
        ];
    }

    /**
     * Get the sport category that owns this court.
     */
    public function sport_category(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class, 'sport_category_id');
    }

    /**
     * Get all bookings associated with this court.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'court_id');
    }

    /**
     * Get all admin unavailability blocks associated with this court.
     */
    public function unavailabilities(): HasMany
    {
        return $this->hasMany(CourtUnavailability::class, 'court_id');
    }
}
