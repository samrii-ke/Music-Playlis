<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AppointmentController;

Route::get('/', fn () => response()->json(['service' => 'CCMASS API', 'ok' => true]));

Route::middleware('api')->group(function () {
    Route::apiResource('complaints', ComplaintController::class);
    Route::apiResource('appointments', AppointmentController::class);
});
