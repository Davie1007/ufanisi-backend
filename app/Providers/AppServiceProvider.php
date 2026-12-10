<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event; // <--- ADD THIS LINE
use App\Listeners\UpdateDonationOnPayment;
use FelixMuhoro\Mpesa\Events\PaymentSuccessful;
use FelixMuhoro\Mpesa\Events\PaymentFailed;
use App\Listeners\HandleRatibaCallback;
use Siberfx\MpesaPayment\Events\RatibaActivated;
use Siberfx\MpesaPayment\Events\RatibaExecuted;
use Siberfx\MpesaPayment\Events\RatibaFailed;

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
        Event::listen(RatibaActivated::class, HandleRatibaCallback::class);
        Event::listen(RatibaExecuted::class, HandleRatibaCallback::class);
        Event::listen(RatibaFailed::class, HandleRatibaCallback::class);
    }
}
