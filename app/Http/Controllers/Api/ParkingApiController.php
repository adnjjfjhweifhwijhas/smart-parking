<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingPlace;

class ParkingApiController extends Controller
{
    public function index()
    {
        $currentTime = now();

        $parkings = Parking::all()->map(function ($parking) use ($currentTime) {

            $availablePlaces = ParkingPlace::where('parking_id', $parking->id)
                ->where('status', '!=', 'occupied')
                ->whereDoesntHave('reservations', function ($query) use ($currentTime) {
                    $query->where('status', 'confirmed')
                        ->where('start_time', '<=', $currentTime)
                        ->where('end_time', '>', $currentTime);
                })
                ->count();

            return [
                'id' => $parking->id,
                'name' => $parking->name,
                'address' => $parking->address,
                'city' => $parking->city,
                'latitude' => $parking->latitude,
                'longitude' => $parking->longitude,
                'total_places' => $parking->places()->count(),
                'available_places' => $availablePlaces,
                'price_per_hour' => $parking->price_per_hour,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $parkings,
        ]);
    }
}