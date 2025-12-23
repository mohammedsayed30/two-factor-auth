<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\Api\ApiTwoFactorController;

use App\Http\Controllers\AuthController;


// Route::get('/register', [AuthController::class, 'showRegister']);
// Route::post('/register', [AuthController::class, 'register']);

// Route::get('/login', [AuthController::class, 'showLogin']);
// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/2fa', [TwoFactorController::class, 'showVerify'])->name('2fa.verify');
// Route::post('/2fa', [TwoFactorController::class, 'verify']);

// Route::middleware('auth')->group(function () {
//     Route::get('/dashboard', fn () => view('dashboard'));

//     Route::get('/2fa/enable', [TwoFactorController::class, 'showEnable']);
//     Route::post('/2fa/enable', [TwoFactorController::class, 'enable']);
//     Route::post('/2fa/confirm', [TwoFactorController::class, 'confirm']);

//     Route::post('/logout', [AuthController::class, 'logout']);
// });



