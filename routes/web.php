<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Home page (redirects to login for now)
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// OTP Verification Routes
Route::get('/verify-otp', [OtpVerificationController::class, 'showVerificationForm'])->name('otp.form');
Route::post('/verify-otp', [OtpVerificationController::class, 'verify'])->name('otp.verify');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Password Setup Routes
Route::get('/password/setup/{token}', [\App\Http\Controllers\Auth\PasswordSetupController::class, 'showSetupForm'])->name('password.setup');
Route::post('/password/setup', [\App\Http\Controllers\Auth\PasswordSetupController::class, 'setup'])->name('password.setup.save');

// Admin Routes (protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard and file manager navigation
    Route::get('/dashboard', [\App\Http\Controllers\Admin\StorageController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{path?}', [\App\Http\Controllers\Admin\StorageController::class, 'index'])
        ->where('path', '.*')
        ->name('dashboard.path');

    // File manager actions
    Route::post('/upload-file', [\App\Http\Controllers\Admin\StorageController::class, 'uploadFile'])->name('upload.file');
    Route::post('/create-folder', [\App\Http\Controllers\Admin\StorageController::class, 'createFolder'])->name('create.folder');
    Route::delete('/delete', [\App\Http\Controllers\Admin\StorageController::class, 'delete'])->name('delete');
    Route::post('/rename', [\App\Http\Controllers\Admin\StorageController::class, 'rename'])->name('rename');

    // User management routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show', 'destroy']);
    Route::patch('/users/{user}/change-status', [\App\Http\Controllers\Admin\UserController::class, 'changeStatus'])->name('users.change-status');
});
