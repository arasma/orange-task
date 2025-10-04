<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderBookEntryController;

// Inertia Home route with data provided as props
Route::get('/', [HomeController::class, 'index'])->name('home');

// Inertia-friendly RESTful endpoint to purge order book data by productCode (DELETE). Exempt from CSRF for simplicity.
Route::delete('/orderbook/{productCode}', [OrderBookEntryController::class, 'purge'])
    ->name('orderbook.destroy');
