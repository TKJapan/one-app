<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\ReviewController;

Route::apiResource('restaurants', RestaurantController::class);
Route::apiResource('reviews', ReviewController::class);
