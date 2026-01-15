<?php

use Illuminate\Support\Facades\Route;
use Modules\Warna\Http\Controllers\WarnaController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('warnas', WarnaController::class)->names('warna');
});
