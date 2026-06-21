<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
Route::post('/checkout', [CheckoutController::class, 'store']);
Route::post('/checkout-event', [CheckoutController::class, 'storeEventDriven']);
