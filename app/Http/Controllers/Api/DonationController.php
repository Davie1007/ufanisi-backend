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
            // Accepts 2547... or 071...
            'phone' => ['required', 'string', 'regex:/^(254|0)[17]\d{8}$/'],
            'amount' => 'required|numeric|min:1|max:150000',
            'type' => 'nullable|string|max:100',
        ]);

        // Normalize phone to 254...
        $phone = $validated['phone'];
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        try {
            $response = Mpesa::stkPush(
                phone: $phone,
                amount: $validated['amount'],
                reference: 'DONATION-' . time(),
                description: 'Donation to Ufanisi Foundation'
            );

            if ($response->accepted()) {
                Donation::create([
                    'name' => $validated['name'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone_number' => $phone,
                    'amount' => $validated['amount'],
                    // Save the tier type here (e.g., 'Basic Needs', 'Monthly Sponsorship')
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

    public function callback(Request $request): JsonResponse
    {
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    public function checkStatus($checkoutRequestId): JsonResponse
    {
        $donation = Donation::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$donation) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        return response()->json([
            'status' => $donation->status, // 'pending', 'success', or 'failed'
            'receipt' => $donation->mpesa_receipt,
        ]);
    }

}
