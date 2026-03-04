<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BonusController;

Route::get('/', function () {
    return view('welcome_mlm');
});

// Users (Distributors/NPP) Routes
Route::resource('users', UserController::class);

// Orders Routes
Route::resource('orders', OrderController::class);

// Bonus Routes
Route::prefix('bonuses')->group(function () {
    Route::get('/', [BonusController::class, 'index'])->name('bonuses.index');
    Route::get('/calculate', [BonusController::class, 'calculateForm'])->name('bonuses.calculate-form');
    Route::post('/calculate', [BonusController::class, 'calculate'])->name('bonuses.calculate');
    Route::get('/summary', [BonusController::class, 'summary'])->name('bonuses.summary');
    Route::get('/{bonus}', [BonusController::class, 'show'])->name('bonuses.show');
});

