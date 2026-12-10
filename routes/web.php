<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationAdminController;
use App\Http\Controllers\Admin\MemberAdminController;
use App\Http\Controllers\Admin\VolunteerAdminController;
use App\Http\Controllers\Admin\PrayerAdminController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\FinancialAdminController;
use App\Http\Controllers\Admin\EventAdminController;

// Public: Admin Login
Route::prefix('admin')->name('admin.')->group(function () {
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Protected: Admin Panel
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/donations', [DonationAdminController::class, 'index'])->name('donations.index');
Route::get('/donations/{id}', [DonationAdminController::class, 'show'])->name('donations.show');

Route::get('/members', [MemberAdminController::class, 'index'])->name('members.index');
Route::delete('/members/{id}', [MemberAdminController::class, 'destroy'])->name('members.destroy');

Route::get('/volunteers', [VolunteerAdminController::class, 'index'])->name('volunteers.index');

Route::get('/prayers', [PrayerAdminController::class, 'index'])->name('prayers.index');
Route::post('/prayers/{id}/approve', [PrayerAdminController::class, 'approve'])->name('prayers.approve');
Route::post('/prayers/{id}/answered', [PrayerAdminController::class, 'markAnswered'])->name('prayers.answered');
Route::delete('/prayers/{id}', [PrayerAdminController::class, 'destroy'])->name('prayers.destroy');

Route::get('/messages', [ContactAdminController::class, 'index'])->name('messages.index');
Route::get('/messages/{id}', [ContactAdminController::class, 'show'])->name('messages.show');
Route::delete('/messages/{id}', [ContactAdminController::class, 'destroy'])->name('messages.destroy');

Route::get('/financials', [FinancialAdminController::class, 'index'])->name('financials.index');
Route::post('/financials', [FinancialAdminController::class, 'store'])->name('financials.store');
Route::delete('/financials/{id}', [FinancialAdminController::class, 'destroy'])->name('financials.destroy');

Route::get('/events', [EventAdminController::class, 'index'])->name('events.index');
Route::post('/events', [EventAdminController::class, 'store'])->name('events.store');
Route::delete('/events/{id}', [EventAdminController::class, 'destroy'])->name('events.destroy');

Route::post('/events/{id}/complete', [EventAdminController::class, 'markCompleted'])->name('events.complete');

});
