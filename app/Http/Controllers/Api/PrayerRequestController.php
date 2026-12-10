<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PrayerRequestReceived;
use App\Models\PrayerRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PrayerRequestController extends Controller
{
    /**
     * Paginated list of approved prayer requests.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 10), 50);

        $requests = PrayerRequest::approved()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Hide emails for privacy
        $requests->getCollection()->transform(function ($item) {
            unset($item->email);
            if ($item->is_anonymous) {
                $item->name = 'Anonymous';
            }
            return $item;
        });

        return response()->json($requests);
    }

    /**
     * Submit a new prayer request.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'request' => 'required|string|max:2000',
            'is_anonymous' => 'boolean',
        ]);

        $prayer = PrayerRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'request' => $validated['request'],
            'is_anonymous' => $validated['is_anonymous'] ?? false,
            'status' => 'pending', // Requires admin approval
        ]);

        return response()->json([
            'message' => 'Your prayer request has been submitted and is awaiting review. Thank you for sharing.',
            'prayer' => $prayer,
        ], 201);
    }

    /**
     * Increment the prayer count (I prayed for this).
     */
    public function pray($id): JsonResponse
    {
        $prayer = PrayerRequest::find($id);

        if (!$prayer || $prayer->status === 'pending') {
            return response()->json(['error' => 'Prayer request not found'], 404);
        }

        $prayer->increment('prayer_count');

        try {
            Mail::to(config('mail.admin_address'))->send(new PrayerRequestReceived($prayer));
        } catch (\Exception $e) {
        }

        return response()->json([
            'message' => 'Thank you for praying!',
            'prayer_count' => $prayer->prayer_count,
        ]);
    }
}
