<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ParkingApiController;

Route::get('/parkings', [ParkingApiController::class, 'index']);