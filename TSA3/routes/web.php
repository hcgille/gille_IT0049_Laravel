<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'welcome']);
Route::get('/tasks', [PageController::class, 'tasks']);
Route::get('/profile', [PageController::class, 'profile']);
Route::get('/about', [PageController::class, 'about']);