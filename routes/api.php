<?php

use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\MemberController;
use Illuminate\Support\Facades\Route;

// Donation Routes
Route::post('/donate', [DonationController::class, 'initiate']);
Route::post('/mpesa/callback', [DonationController::class, 'callback']);

// Member Route
Route::post('/members', [MemberController::class, 'store']);
Route::get('/members', [MemberController::class, 'index']);
