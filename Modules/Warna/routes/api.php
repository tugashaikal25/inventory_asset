<?php

use Illuminate\Support\Facades\Route;
use Modules\Warna\Http\Controllers\WarnaController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('warnas', WarnaController::class)->names('warna');
});
