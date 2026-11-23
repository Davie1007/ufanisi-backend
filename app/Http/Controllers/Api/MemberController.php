<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string',
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Thank you for joining the Ufanisi family!',
            'member' => $member
        ], 201);
    }
}
