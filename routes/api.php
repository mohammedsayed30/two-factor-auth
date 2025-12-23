<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiTwoFactorController;


// Define API routes here
Route::get('/2fa-status/{user_id}', [ApiTwoFactorController::class, 'status']);


Route::post('/enable-2fa/{id}', [ApiTwoFactorController::class, 'enable']);
Route::post('/verify-2fa/{id}', [ApiTwoFactorController::class, 'verify']);
