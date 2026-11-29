<?php

use App\NativeComponents\Settings;
use App\NativeComponents\TripPhotos;
use App\NativeComponents\Trips;
use Illuminate\Support\Facades\Route;

Route::native('/', Trips::class);
Route::native('/trips/{trip}', TripPhotos::class);
Route::native('/settings', Settings::class);
