<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'venue_name',
    'description',
    'address',
    'google_maps_url',
    'open_time',
    'close_time',
    'contact_whatsapp',
])]
class VenueSetting extends Model
{
    //
}
