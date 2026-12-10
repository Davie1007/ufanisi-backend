<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContributorController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\FinancialController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\PrayerRequestController;
use App\Http\Controllers\Api\RatibaController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\VolunteerController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Support\Facades\Route;

Route::post('/donate', [DonationController::class, 'initiate']);
Route::get('/donate/status/{checkoutRequestId}', [DonationController::class, 'checkStatus']);

Route::post('/sponsor/recurring', [RatibaController::class, 'create']);
Route::get('/donate/check-by-phone', [DonationController::class, 'checkByPhone']);

Route::get('/members', [MemberController::class, 'index']);
Route::post('/members', [MemberController::class, 'store']);

Route::get('/contributors', [ContributorController::class, 'index']);

Route::post('/contact', [ContactController::class, 'store']);

Route::post('/volunteers', [VolunteerController::class, 'store']);

Route::get('/events/next', [EventController::class, 'next']);

Route::get('/financials/summary', [FinancialController::class, 'summary']);
Route::get('/financials/recent', [FinancialController::class, 'recent']);

Route::get('/prayers', [PrayerRequestController::class, 'index']);
Route::post('/prayers', [PrayerRequestController::class, 'store']);
Route::post('/prayers/{id}/pray', [PrayerRequestController::class, 'pray']);

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);
Route::get('/newsletter/verify/{token}', [NewsletterController::class, 'verify']);
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe']);

