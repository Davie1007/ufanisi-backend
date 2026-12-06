<?php

namespace App\Listeners;

use App\Models\Donation;
use FelixMuhoro\Mpesa\Events\PaymentSuccessful;
use FelixMuhoro\Mpesa\Events\PaymentFailed;
use Illuminate\Support\Facades\Log;

class UpdateDonationOnPayment
{
    public function handle(PaymentSuccessful|PaymentFailed $event): void
    {
        $checkoutRequestId = $event->payload->checkoutRequestId ?? null;
        
        if (!$checkoutRequestId) {
            return;
        }

        $donation = Donation::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$donation) {
            Log::warning('Donation not found for callback', ['checkout_id' => $checkoutRequestId]);
            return;
        }

        if ($event instanceof PaymentSuccessful) {
            $donation->update([
                'status' => 'success',
                'mpesa_receipt' => $event->payload->mpesaReceiptNumber,
            ]);
        } else {
            $donation->update(['status' => 'failed']);
        }
    }
}
