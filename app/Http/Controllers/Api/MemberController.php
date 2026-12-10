<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\MembershipWelcome;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MemberController extends Controller
{
    /**
     * Paginated list of members.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 50);

        $members = Member::active()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($members);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);

        // Normalize phone just in case
        $phone = $validated['phone'];
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        // updateOrCreate prevents a crash if they already paid with this email
        $member = Member::updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $phone,
                'is_active' => true
            ]
        );

        try {
            Mail::to($member->email)->send(new MembershipWelcome($member));
        } catch (\Exception $e) {
        }

        return response()->json([
            'message' => 'Welcome to the Ufanisi family!',
            'member' => $member,
        ], 201);
    }
}
