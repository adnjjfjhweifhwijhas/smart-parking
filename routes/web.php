<?php

use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DachController;
use App\Http\Controllers\Admin\ParkingController;
use App\Http\Controllers\Admin\ParkingPlaceController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [DachController::class, 'index'])
        ->name('admin.dashboard');

    // Parkings
    Route::get('/parkings', [ParkingController::class, 'index'])
        ->name('admin.parkings.index');

    Route::get('/parkings/create', [ParkingController::class, 'create'])
        ->name('admin.parkings.create');

    Route::post('/parkings', [ParkingController::class, 'store'])
        ->name('admin.parkings.store');

    Route::get('/parkings/{id}/edit', [ParkingController::class, 'edit'])
        ->name('admin.parkings.edit');

    Route::put('/parkings/{id}', [ParkingController::class, 'update'])
        ->name('admin.parkings.update');

    Route::delete('/parkings/{id}', [ParkingController::class, 'destroy'])
        ->name('admin.parkings.destroy');

    // Places
    Route::get('/parkings/{parkingId}/places', [ParkingPlaceController::class, 'index'])
        ->name('admin.places.index');

    Route::get('/parkings/{parkingId}/places/create', [ParkingPlaceController::class, 'create'])
        ->name('admin.places.create');

    Route::post('/parkings/{parkingId}/places', [ParkingPlaceController::class, 'store'])
        ->name('admin.places.store');
    Route::get('/places/{id}/edit', [ParkingPlaceController::class, 'edit'])
    ->name('admin.places.edit');

Route::put('/places/{id}', [ParkingPlaceController::class, 'update'])
    ->name('admin.places.update');
Route::delete('/places/{id}', [ParkingPlaceController::class, 'destroy'])
    ->name('admin.places.destroy');
    
Route::get('/reservations', [ReservationController::class, 'index'])
    ->name('admin.reservations.index');

Route::put('/reservations/{id}/status', [ReservationController::class, 'updateStatus'])
    ->name('admin.reservations.updateStatus');
Route::get('/users', [UserController::class, 'index'])
    ->name('admin.users.index');

Route::delete('/users/{id}', [UserController::class, 'destroy'])
    ->name('admin.users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';