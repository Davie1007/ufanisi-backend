<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sponsorship;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Siberfx\MpesaPayment\Laravel\Facades\Mpesa;
use Siberfx\MpesaPayment\Enums\StandingOrderFrequency;

class RatibaController extends Controller
{
    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:100',
            'tier' => 'nullable|string',
        ]);

        // Normalize phone
        $phone = $validated['phone'];
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        $startDate = now()->addDay();
        $endDate = now()->addYear();

        try {
            $response = Mpesa::ratiba()->create(
                name: 'Ufanisi Sponsorship - ' . $validated['email'],
                amount: $validated['amount'],
                phone: $phone,
                startDate: $startDate,
                endDate: $endDate,
                frequency: StandingOrderFrequency::Monthly,
                accountReference: 'SPONSOR-' . time(),
            );

            $sponsorship = Sponsorship::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $phone,
                'amount' => $validated['amount'],
                'tier' => $validated['tier'] ?? 'custom',
                'status' => 'pending',
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

            return response()->json([
                'message' => 'Standing order request sent. Please approve on your phone.',
                'sponsorship_id' => $sponsorship->id,
            ], 202);

        } catch (\Exception $e) {
            \Log::error('Ratiba Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create standing order'], 500);
        }
    }
}
