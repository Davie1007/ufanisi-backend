<?php

namespace App\Listeners;

use App\Models\Donation;
use App\Models\FinancialRecord;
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

        if (!$donation || $donation->status !== 'pending') {
            return;
        }

        if ($event instanceof PaymentSuccessful) {
            $donation->update([
                'status' => 'success',
                'mpesa_receipt' => $event->payload->mpesaReceiptNumber,
            ]);

            // Create a financial record automatically
            FinancialRecord::create([
                'type' => 'income',
                'category' => $donation->type, // 'One-time Donation', 'Monthly Sponsorship', etc.
                'description' => 'M-Pesa receipt: ' . ($donation->mpesa_receipt ?? 'N/A') . ' from ' . ($donation->name ?? 'Anonymous'),
                'amount' => $donation->amount,
                'record_date' => now(),
            ]);

            Log::info('Donation success + financial record created', ['id' => $donation->id]);
        } else {
            $donation->update(['status' => 'failed']);
        }
    }
}
