<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventAdminController extends Controller
{
    public function index()
    {
        $events = Event::latest('starts_at')->paginate(20);
        return view('admin.events.index', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'starts_at' => 'required|date',
        ]);

        Event::create($validated);
        return back()->with('success', 'Event created.');
    }

    public function destroy($id)
    {
        Event::findOrFail($id)->delete();
        return back()->with('success', 'Event deleted.');
    }

    public function markCompleted($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => 'completed']);
        return back()->with('success', 'Visit marked as completed. New donations and volunteers will now be tracked for the next upcoming visit.');
    }

}
