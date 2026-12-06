<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use FelixMuhoro\Mpesa\Facades\Mpesa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DonationController extends Controller
{
    public function initiate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|regex:/^254[17]\d{8}$/', // Format: 254712345678
            'amount' => 'required|numeric|min:1|max:150000',
            'type' => 'nullable|string|max:100',
        ]);

        try {
            $response = Mpesa::stkPush(
                phone: $validated['phone'],
                amount: $validated['amount'],
                reference: 'DONATION-' . time(),
                description: 'Donation to Ufanisi Foundation'
            );

            if ($response->accepted()) {
                Donation::create([
                    'name' => $validated['name'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone_number' => $validated['phone'],
                    'amount' => $validated['amount'],
                    'type' => $validated['type'] ?? 'One-time Donation',
                    'checkout_request_id' => $response->checkoutRequestId,
                    'status' => 'pending',
                ]);

                return response()->json([
                    'message' => 'STK Push sent. Please enter your M-Pesa PIN.',
                    'checkout_request_id' => $response->checkoutRequestId,
                ], 202);
            }

            return response()->json(['error' => 'M-Pesa request rejected'], 400);
        } catch (\Exception $e) {
            Log::error('M-Pesa STK Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to initiate payment'], 500);
        }
    }

    /**
     * Safaricom callback endpoint.
     * The package ships this route at /mpesa/callback/stk by default,
     * but you can also define your own and listen to events.
     * For simplicity, we're using the package's event system (see below).
     */
    public function callback(Request $request): JsonResponse
    {
        // The package handles the callback internally and dispatches events.
        // We just return a 200 to acknowledge receipt.
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
