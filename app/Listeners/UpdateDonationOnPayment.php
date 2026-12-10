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
        // The package provides the checkout ID in the event payload
        $checkoutRequestId = $event->payload->checkoutRequestId ?? null;

        if (!$checkoutRequestId) {
            Log::warning('M-Pesa callback missing CheckoutRequestID');
            return;
        }

        $donation = Donation::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$donation) {
            Log::warning('Donation not found for callback', ['checkout_id' => $checkoutRequestId]);
            return;
        }

        // Prevent double-processing
        if ($donation->status !== 'pending') {
            return;
        }

        if ($event instanceof PaymentSuccessful) {
            $donation->update([
                'status' => 'success',
                'mpesa_receipt' => $event->payload->mpesaReceiptNumber,
            ]);
            Log::info('Donation successful', ['id' => $donation->id]);
        } else {
            $donation->update(['status' => 'failed']);
            Log::info('Donation failed', ['id' => $donation->id]);
        }
    }
}
