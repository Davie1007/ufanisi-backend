<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event; // <--- ADD THIS LINE
use App\Listeners\UpdateDonationOnPayment;
use FelixMuhoro\Mpesa\Events\PaymentSuccessful;
use FelixMuhoro\Mpesa\Events\PaymentFailed;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(PaymentSuccessful::class, UpdateDonationOnPayment::class);
        Event::listen(PaymentFailed::class, UpdateDonationOnPayment::class);
    }
}
