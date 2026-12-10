<?php

namespace App\Listeners;

use App\Models\Sponsorship;
use Illuminate\Support\Facades\Log;

class HandleRatibaCallback
{
    public function handle($event): void
    {
        $payload = $event->payload ?? $event;

        // Extract the account reference or standing order ID
        $reference = $payload->accountReference ?? $payload->standingOrderRef ?? null;

        if (!$reference) {
            Log::warning('Ratiba callback missing reference', (array) $payload);
            return;
        }

        // Find the sponsorship by the reference or phone
        $sponsorship = Sponsorship::where('standing_order_ref', $reference)
            ->orWhere('phone', $payload->phone ?? '')
            ->first();

        if (!$sponsorship) {
            Log::warning('Sponsorship not found for Ratiba callback', ['ref' => $reference]);
            return;
        }

        if ($event instanceof \Siberfx\MpesaPayment\Events\RatibaActivated) {
            $sponsorship->update([
                'status' => 'active',
                'standing_order_ref' => $reference,
            ]);
            Log::info('Sponsorship activated', ['id' => $sponsorship->id]);
        }

        if ($event instanceof \Siberfx\MpesaPayment\Events\RatibaExecuted) {
            // A debit was successful
            Log::info('Sponsorship debit successful', [
                'id' => $sponsorship->id,
                'amount' => $payload->amount ?? null,
            ]);
        }

        if ($event instanceof \Siberfx\MpesaPayment\Events\RatibaFailed) {
            $sponsorship->increment('failure_count');
            if ($sponsorship->failure_count >= 3) {
                $sponsorship->update(['status' => 'failed']);
            }
            Log::warning('Sponsorship debit failed', ['id' => $sponsorship->id]);
        }
    }
}
