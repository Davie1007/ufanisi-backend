<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Volunteer::with('event');

        if ($request->event_id) {
            $query->where('event_id', $request->event_id);
        } else {
            $upcoming = Event::upcoming()->first();
            if ($upcoming) {
                $query->where('event_id', $upcoming->id);
            }
        }

        $volunteers = $query->latest()->paginate(20)->withQueryString();
        $events = Event::orderBy('starts_at', 'desc')->get();

        return view('admin.volunteers.index', compact('volunteers', 'events'));
    }
}
