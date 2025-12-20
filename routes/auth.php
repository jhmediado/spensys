<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Models\Cluster;
use App\Models\Setting;
use App\Models\Track;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

// Guest routes (registration, login, forgot password)
Route::middleware('guest')->group(function () {

    // Route::post('/admission-form', [AdmissionController::class, 'submit'])->name('admission.submit');

    // Public admission form
    Route::post('/admission/submit', [AdmissionController::class, 'submit'])->name('admission.submit');
    // Route::get('register', [RegisteredUserController::class, 'create'])
    //     ->name('register');
    // Route::post('register', [RegisteredUserController::class, 'store']);

    // Route::get('login', [AuthenticatedSessionController::class, 'create'])
    //     ->name('login');
    // Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Redirect GET requests to your combined /auth view
    Route::get('/login', function () {
        $tracks = Track::all();
        $clusters = Cluster::all();

        $settings = Setting::first();
        $now = Carbon::now();

        $admissionOpen = $settings &&
            $settings->admission_start &&
            $settings->admission_end &&
            $now->between($settings->admission_start, $settings->admission_end);

        return view('auth.login', compact('tracks', 'clusters', 'admissionOpen'));
    })->name('login');

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');

    // Keep the POST routes for real authentication
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// Authenticated routes (email verification, logout, password confirm)
Route::middleware('auth')->group(function () {
    // Email verification
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Password confirmation & update
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
