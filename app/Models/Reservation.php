<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'parking_id',
        'parking_place_id',
        'start_time',
        'end_time',
        'status',
        'total_price',
    ];

    // Relation avec User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relation avec Parking
    public function parking(): BelongsTo
    {
        return $this->belongsTo(Parking::class);
    }

    // Relation avec ParkingPlace
    public function parkingPlace(): BelongsTo
    {
        return $this->belongsTo(ParkingPlace::class);
    }

    // Relation avec Payment
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}