<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrayerRequest;

class PrayerAdminController extends Controller
{
    public function index()
    {
        $prayers = PrayerRequest::latest()->paginate(20);
        return view('admin.prayers.index', compact('prayers'));
    }

    public function approve($id)
    {
        PrayerRequest::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Prayer approved.');
    }

    public function markAnswered($id)
    {
        PrayerRequest::findOrFail($id)->update(['status' => 'answered']);
        return back()->with('success', 'Marked as answered.');
    }

    public function destroy($id)
    {
        PrayerRequest::findOrFail($id)->delete();
        return back()->with('success', 'Prayer deleted.');
    }
}
