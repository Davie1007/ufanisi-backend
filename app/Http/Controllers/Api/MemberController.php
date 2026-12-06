<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Paginated list of members.
     * GET /api/members?page=1&per_page=15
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
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|regex:/^254[17]\d{8}$/',
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Welcome to the Ufanisi family!',
            'member' => $member,
        ], 201);
    }
}
