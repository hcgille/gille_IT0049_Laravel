
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;

// Public POS pages
Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

// Breeze dashboard
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// Protected resource routes
Route::middleware('auth')->group(function () {

    Route::resource('customers', CustomerController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('users', UserController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

});

// Breeze profile routes
Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        \App\Http\Controllers\ProfileController::class, 'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        \App\Http\Controllers\ProfileController::class, 'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        \App\Http\Controllers\ProfileController::class, 'destroy'
    ])->name('profile.destroy');
});

// Breeze authentication routes
require __DIR__.'/auth.php';
