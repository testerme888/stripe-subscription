<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\SubscriptionController as UserSub;
use App\Http\Controllers\Admin\SubscriptionController as AdminSub;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Login routes

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// User registration
Route::get('/register', [RegisterController::class, 'showUserRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);



/*
|--------------------------------------------------------------------------
| User Routes (Role: user)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function(){

    // User dashboard
    Route::get('/dashboard', [UserSub::class, 'dashboard'])->name('user.dashboard');

    // List packages
    Route::get('/packages', [UserSub::class, 'index'])->name('user.packages');

    // Request a package
    Route::get('/package/request/{id}', [UserSub::class, 'requestPackage'])->name('user.package.request');

    // Payment workflow
    Route::get('/payment/code', [PaymentController::class, 'showPaymentForm'])->name('payment.code');
    Route::post('/payment/verify', [PaymentController::class, 'verifyCode'])->name('payment.verify');
    Route::get('/payment/pay/{id}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment/success/{id}', [PaymentController::class, 'success'])->name('payment.success');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Role: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // Admin login routes
    Route::get('/login', [LoginController::class, 'adminShowLoginForm'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'adminLogin']);

    // Routes protected by auth + admin role
    Route::middleware(['auth', 'role:admin', 'isAdmin'])->group(function() {

        // Admin dashboard showing all requests
        Route::get('/dashboard', [AdminSub::class, 'index'])->name('admin.dashboard');

        // Show pending subscription requests
        Route::get('/requests', [AdminSub::class, 'requests'])->name('admin.requests');

        // Approve a subscription request (with amount & verification code)
        Route::post('/approve/{id}', [AdminSub::class, 'approve'])->name('admin.approve');

        // Optional: logout for admin
        Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');
    });
});