<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
    // Route::get('experts', [ApiController::class, 'listExpert']);
})->middleware('auth:sanctum');


Route::prefix('admin')->group(function () {
    Route::post('register-step1', [AuthController::class, 'registerStep1']);
    Route::post('register-step2', [AuthController::class, 'registerStep2']);
    Route::post('register-step3', [AuthController::class, 'registerStep3']);

    Route::post('login', [AuthController::class, 'login']);
    Route::post('verify-otp', [AuthController::class, 'verifyOtp']);

    Route::post('edit-profile', [AuthController::class, 'editProfile']);
});
