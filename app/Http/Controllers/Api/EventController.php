<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{

    public function next(): JsonResponse
    {
        // Get the next upcoming event
        $event = Event::upcoming()->first();

        if (!$event) {
            return response()->json(['message' => 'No upcoming events'], 404);
        }

        // Ensure we return the exact format the frontend expects
        return response()->json([
            'id' => $event->id,
            'title' => $event->title,
            'venue' => $event->venue,
            'latitude' => (float) $event->latitude,
            'longitude' => (float) $event->longitude,
            'starts_at' => $event->starts_at->toIso8601String(),
        ]);
    }
}
