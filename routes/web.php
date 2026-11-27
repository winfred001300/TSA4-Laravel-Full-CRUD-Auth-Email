<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

// Homepage - Display Today's Tasks
Route::get('/', function () {
    $tasks = Task::whereDate('task_date', today())->get();

    return view('welcome', compact('tasks'));
});

// About Page
Route::get('/about', [TaskController::class, 'about'])->name('about');

Route::get('/developer-profile', [TaskController::class, 'profile'])->name('developer.profile');

// Task Management Routes - Protected by Breeze Authentication
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class)->except(['show']);
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
