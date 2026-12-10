<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'roles' => 'required|array|min:1',
            'roles.*' => 'string|max:100',
        ]);

        $volunteer = Volunteer::create([
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'roles' => $validated['roles'],
        ]);

        return response()->json([
            'message' => 'Thank you for volunteering! We will be in touch soon.',
            'volunteer' => $volunteer,
        ], 201);
    }
}
