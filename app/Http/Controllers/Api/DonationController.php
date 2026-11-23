<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use FelixMuhoro\Mpesa\Facades\Mpesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DonationController extends Controller
{
    public function initiate(Request $request)
    {
        $request->validate([
            'phone' => 'required|string', // e.g., 254712345678
            'amount' => 'required|numeric|min:1',
        ]);

        try {
            // Initiate STK Push
            $response = Mpesa::stkPush(
                phone: $request->phone,
                amount: $request->amount,
                reference: 'DONATION-' . time(),
                description: 'Donation to Ufanisi Foundation'
            );

            if ($response->accepted()) {
                // Save the pending transaction
                Donation::create([
                    'phone_number' => $request->phone,
                    'amount' => $request->amount,
                    'checkout_request_id' => $response->checkoutRequestId,
                    'status' => 'pending',
                ]);

                return response()->json([
                    'message' => 'STK Push sent. Please enter your M-Pesa PIN.',
                    'checkout_request_id' => $response->checkoutRequestId
                ]);
            }

            return response()->json(['error' => 'M-Pesa request rejected'], 400);

        } catch (\Exception $e) {
            Log::error('M-Pesa STK Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to initiate payment'], 500);
        }
    }

    // Safaricom will call this URL automatically after the user enters their PIN
    public function callback(Request $request)
    {
        $data = $request->all();
        Log::info('M-Pesa Callback:', $data);

        $checkoutRequestId = $data['Body']['stkCallback']['CheckoutRequestID'] ?? null;
        $resultCode = $data['Body']['stkCallback']['ResultCode'] ?? null;

        if ($checkoutRequestId) {
            $donation = Donation::where('checkout_request_id', $checkoutRequestId)->first();

            if ($donation) {
                if ($resultCode == 0) {
                    // Success
                    $receipt = $data['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'] ?? null;
                    $donation->update([
                        'status' => 'success',
                        'mpesa_receipt' => $receipt
                    ]);
                } else {
                    // Failed (cancelled, insufficient funds, etc.)
                    $donation->update(['status' => 'failed']);
                }
            }
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
