<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parking extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'latitude',
        'longitude',
        'total_places',
        'available_places',
        'price_per_hour',
    ];

    // Un parking possède plusieurs places
    public function places(): HasMany
    {
        return $this->hasMany(ParkingPlace::class);
    }

    // Un parking possède plusieurs réservations
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}