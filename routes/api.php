<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;

Route::post('auth/resend-verification', [AuthApiController::class, 'resendVerification']);
Route::post('auth/verify', [AuthApiController::class, 'verify']);
