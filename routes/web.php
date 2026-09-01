<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Guest Routes (Unauthenticated Visitors)
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected App Routes (Logged-in Users)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [WorkoutController::class, 'index'])->name('dashboard');

    // Workouts (Manual Form & Camera Detector)
    Route::get('/exercise', [WorkoutController::class, 'showExercise'])->name('exercise');
    Route::get('/exercise/camera', [WorkoutController::class, 'showPoseDetector'])->name('exercise.camera');
    Route::post('/workout/save', [WorkoutController::class, 'store'])->name('workout.save');

    // Profile & Logout
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin Routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
        Route::get('/admins/create', [\App\Http\Controllers\AdminController::class, 'createAdminForm'])->name('admins.create');
        Route::post('/admins', [\App\Http\Controllers\AdminController::class, 'storeAdmin'])->name('admins.store');
        Route::get('/users/{user}/edit', [\App\Http\Controllers\AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/exercises', [\App\Http\Controllers\AdminController::class, 'exercises'])->name('exercises');
        Route::get('/exercises/{exercise}/edit', [\App\Http\Controllers\AdminController::class, 'editExercise'])->name('exercises.edit');
        Route::put('/exercises/{exercise}', [\App\Http\Controllers\AdminController::class, 'updateExercise'])->name('exercises.update');
        Route::delete('/exercises/{exercise}', [\App\Http\Controllers\AdminController::class, 'deleteExercise'])->name('exercises.delete');
        Route::post('/exercises', [\App\Http\Controllers\AdminController::class, 'storeExercise'])->name('exercises.store');
    });
});
