<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Pages

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AuthController;






Route::prefix('admin')->group(function () {

    // Login
    Route::get('login', [AuthController::class, 'showLoginForm'])
        ->name('admin.login.form');

    Route::post('login', [AuthController::class, 'login'])
        ->name('admin.login.submit');

    // Register
    Route::get('register', [AuthController::class, 'showRegisterForm'])
        ->name('admin.register.form');

    Route::post('register', [AuthController::class, 'register'])
        ->name('admin.register.submit');

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])
        ->name('admin.logout');
});


/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SportController;
use App\Http\Controllers\Admin\ExpertController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */
    Route::get('users/data', [UserController::class, 'data'])
        ->name('users.data');

    Route::resource('users', UserController::class);


    /*
    |--------------------------------------------------------------------------
    | SPORTS
    |--------------------------------------------------------------------------
    */
    Route::get('sports/data', [SportController::class, 'data'])
        ->name('sports.data');

    Route::resource('sports', SportController::class);


    /*
    |--------------------------------------------------------------------------
    | EXPERTS
    |--------------------------------------------------------------------------
    */
    Route::get('experts/data', [ExpertController::class, 'data'])
        ->name('experts.data');

    Route::resource('experts', ExpertController::class);
});


