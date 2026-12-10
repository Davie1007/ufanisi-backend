<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Event;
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
            'phone' => ['required', 'string', 'regex:/^(254|0)[17]\d{8}$/'],
            'amount' => 'required|numeric|min:1|max:150000',
            'type' => 'nullable|string|max:100',
        ]);

        $phone = $validated['phone'];
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        // 1. Try to get an upcoming event
        $event = Event::upcoming()->first();

        // 2. If none, try to get the latest event (even if completed)
        if (!$event) {
            $event = Event::latest('starts_at')->first();
        }

        // 3. If still none (fresh install), create a generic one
        if (!$event) {
            $event = Event::create([
                'title' => 'General Donations',
                'venue' => 'Online',
                'latitude' => -1.286389,
                'longitude' => 36.817223,
                'starts_at' => now()->addYear(),
                'status' => 'upcoming',
            ]);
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
                    'event_id' => $event->id, // Always attached to an event
                    'name' => $validated['name'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone_number' => $phone,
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

    public function checkStatus($checkoutRequestId): JsonResponse
    {
        $donation = Donation::where('checkout_request_id', $checkoutRequestId)->first();

        if (!$donation) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        return response()->json([
            'status' => $donation->status,
            'receipt' => $donation->mpesa_receipt,
        ]);
    }

    public function checkByPhone(Request $request): JsonResponse
    {
        $request->validate(['phone' => 'required|string']);

        $phone = $request->query('phone');
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        $donation = Donation::where('phone_number', $phone)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$donation) {
            return response()->json(['status' => 'not_found']);
        }

        return response()->json([
            'status' => $donation->status,
            'amount' => $donation->amount,
            'receipt' => $donation->mpesa_receipt,
            'created_at' => $donation->created_at->toIso8601String(),
        ]);
    }

    public function callback(Request $request): JsonResponse
    {
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
