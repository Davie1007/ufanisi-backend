<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContributorController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\MemberController;
use Illuminate\Support\Facades\Route;

// Donations (M-Pesa STK Push)
Route::post('/donate', [DonationController::class, 'initiate']);
Route::get('/donate/status/{checkoutRequestId}', [DonationController::class, 'checkStatus']);

// Members
Route::get('/members', [MemberController::class, 'index']); // Paginated
Route::post('/members', [MemberController::class, 'store']);

// Contributors (unified list with pagination)
Route::get('/contributors', [ContributorController::class, 'index']);

// Contact
Route::post('/contact', [ContactController::class, 'store']);
