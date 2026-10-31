<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LandingPageController;

Route::prefix('v1')->group(function () {
    Route::get('/landing-data', [LandingPageController::class, 'index']);
});
