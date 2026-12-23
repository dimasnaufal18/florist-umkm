<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\DeliveryZoneController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:ADMIN')->group(function () {

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductCatalogController::class);
        Route::resource('delivery-zones', DeliveryZoneController::class);
        Route::resource('orders', OrderController::class);

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::post('/orders/{order}/payments', [PaymentController::class, 'store'])
            ->name('payments.store');

        Route::patch('/payments/{payment}/verify', [PaymentController::class, 'verify'])
            ->name('payments.verify');

        Route::patch('/payments/{payment}/reject', [PaymentController::class, 'reject'])
            ->name('payments.reject');


    });

});