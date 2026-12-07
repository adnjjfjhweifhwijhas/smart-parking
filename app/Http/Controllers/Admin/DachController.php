<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Parking;
use App\Models\Reservation;
use App\Models\ParkingPlace;
use App\Http\Controllers\UserController;
class DachController extends Controller
{
    public function index()
    {
        $parkings = Parking::count();

        $reservation = Reservation::count();

        $users = User::count();

        $currentTime = now();

$availablePlaces = ParkingPlace::where('status', '!=', 'occupied')
    ->whereDoesntHave('reservations', function ($query) use ($currentTime) {
        $query->where('status', 'confirmed')
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>', $currentTime);
    })
    ->count();

        $reservedPlaces = ParkingPlace::whereHas('reservations', function ($query) use ($currentTime) {
    $query->where('status', 'confirmed')
        ->where('start_time', '<=', $currentTime)
        ->where('end_time', '>', $currentTime);
})->count();

        return view('dach', compact(
            'parkings',
            'users',
            'reservation',
            'availablePlaces',
            'reservedPlaces'
        ));
    }
}