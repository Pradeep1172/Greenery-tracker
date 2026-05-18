<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlantationEventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // OTP Verification Routes
    Route::get('/otp/verify', [AuthController::class, 'showOtpVerification'])->name('otp.notice');
    Route::post('/otp/verify', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend');

    // Protected by verified middleware
    Route::get('/pending-approval', [AuthController::class, 'pendingApproval'])
        ->middleware('verified')
        ->name('pending-approval');
        
    Route::get('/account-rejected', [AuthController::class, 'rejected'])->name('rejected');
});

Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/events', [PlantationEventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [PlantationEventController::class, 'show'])->name('events.show');

    Route::middleware('auth')->group(function () {
        Route::post('/events/{event}/join', [PlantationEventController::class, 'join'])->name('events.join');
        Route::post('/events/{event}/leave', [PlantationEventController::class, 'leave'])->name('events.leave');
        Route::post('/events/{event}/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('events.feedback.store');
    });

    Route::middleware('proposer')->prefix('proposer')->name('proposer.')->group(function () {
        Route::get('/events', [PlantationEventController::class, 'proposerIndex'])->name('events.index');
        Route::get('/events/create', [PlantationEventController::class, 'create'])->name('events.create');
        Route::post('/events', [PlantationEventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [PlantationEventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [PlantationEventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [PlantationEventController::class, 'destroy'])->name('events.destroy');
    });
});

Route::middleware(['auth', 'approved', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/approve', [AdminController::class, 'approve'])->name('users.approve');
    Route::post('/users/{user}/reject', [AdminController::class, 'reject'])->name('users.reject');
    Route::get('/events', [AdminController::class, 'events'])->name('events');
});
