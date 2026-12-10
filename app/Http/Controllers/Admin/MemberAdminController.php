<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;

class MemberAdminController extends Controller
{
    public function index()
    {
        $members = Member::active()->latest()->paginate(20);
        return view('admin.members.index', compact('members'));
    }

    public function destroy($id)
    {
        Member::findOrFail($id)->delete();
        return back()->with('success', 'Member removed.');
    }
}
