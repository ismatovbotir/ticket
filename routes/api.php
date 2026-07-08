<?php

use App\Http\Controllers\Api\LocalItemsController;
use App\Http\Controllers\Api\ReceiptIngestionController;
use Illuminate\Support\Facades\Route;

Route::post('/shops/receipts', ReceiptIngestionController::class)->middleware('pos.token');
Route::post('/local/items', LocalItemsController::class)->middleware('local.only');
