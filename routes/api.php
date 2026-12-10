<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContributorController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\VolunteerController;
use Illuminate\Support\Facades\Route;

Route::post('/donate', [DonationController::class, 'initiate']);
Route::get('/donate/status/{checkoutRequestId}', [DonationController::class, 'checkStatus']);

Route::get('/members', [MemberController::class, 'index']);
Route::post('/members', [MemberController::class, 'store']);

Route::get('/contributors', [ContributorController::class, 'index']);

Route::post('/contact', [ContactController::class, 'store']);

Route::post('/volunteers', [VolunteerController::class, 'store']);
