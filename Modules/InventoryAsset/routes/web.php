<?php

use Illuminate\Support\Facades\Route;
use Modules\InventoryAsset\Http\Controllers\InventoryAssetController;
use Modules\InventoryAsset\Http\Controllers\WarnaControllers;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('inventoryassets', InventoryAssetController::class)->names('inventoryasset');
});

route::get('/warna',[WarnaController::class, 'index'])
    ->name('warna.index');