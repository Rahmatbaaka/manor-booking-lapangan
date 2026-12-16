<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'name',
    'slug',
    'description',
    'is_active',
])]
class SportCategory extends Model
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
     * Get all courts under this sport category.
     */
    public function courts(): HasMany
    {
        return $this->hasMany(Court::class, 'sport_category_id');
    }

    /**
     * Get all bookings across courts in this sport category.
     */
    public function bookings(): HasManyThrough
    {
        return $this->hasManyThrough(
            Booking::class,
            Court::class,
            'sport_category_id',
            'court_id'
        );
    }
}
