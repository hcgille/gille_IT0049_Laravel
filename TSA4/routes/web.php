<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'welcome'])->name('welcome');

Route::get('/tasks', [TaskController::class, 'index'])
    ->name('tasks.index');

Route::get('/profile', [PageController::class, 'profile'])
    ->name('public.profile');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

// Breeze redirects successful logins to /dashboard.
// Send logged-in users to the Task List.
Route::get('/dashboard', function () {
    return redirect()->route('tasks.index');
})->middleware('auth')->name('dashboard');

// Viewing a task is public.
Route::get('/tasks/{task}', [TaskController::class, 'show'])
    ->whereNumber('task')
    ->name('tasks.show');

// Only task management actions require login.
Route::middleware('auth')->group(function () {
    Route::get('/tasks/create', [TaskController::class, 'create'])
        ->name('tasks.create');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');

    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->whereNumber('task')
        ->name('tasks.edit');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->whereNumber('task')
        ->name('tasks.update');

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->whereNumber('task')
        ->name('tasks.destroy');
});

require __DIR__ . '/auth.php';