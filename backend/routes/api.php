<?php

use App\Http\Controllers\Api\MobileAuthController;
use App\Http\Controllers\Api\ObservationApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/auth/login', [MobileAuthController::class, 'login'])->middleware('throttle:5,1')->name('login');
    Route::middleware(['eleven.mobile', 'throttle:60,1'])->group(function () {
        Route::get('/me', [MobileAuthController::class, 'me'])->name('me');
        Route::post('/auth/logout', [MobileAuthController::class, 'logout'])->name('logout');
        Route::get('/observaciones', [ObservationApiController::class, 'index'])->name('observations.index');
        Route::post('/observaciones', [ObservationApiController::class, 'store'])->name('observations.store');
        Route::get('/observaciones/{observation}', [ObservationApiController::class, 'show'])->whereNumber('observation')->name('observations.show');
        Route::match(['put', 'patch'], '/observaciones/{observation}', [ObservationApiController::class, 'update'])->whereNumber('observation')->name('observations.update');
        Route::delete('/observaciones/{observation}', [ObservationApiController::class, 'destroy'])->whereNumber('observation')->name('observations.destroy');
    });
});
