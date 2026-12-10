<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Event;
use Illuminate\Http\Request;

class DonationAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Donation::with('event');

        if ($request->event_id) {
            // Show a specific event
            $query->where('event_id', $request->event_id);
        } else {
            // Show upcoming event PLUS any orphaned donations
            $upcoming = Event::upcoming()->first();
            if ($upcoming) {
                $query->where(function ($q) use ($upcoming) {
                    $q->where('event_id', $upcoming->id)
                        ->orWhereNull('event_id');
                });
            }
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $donations = $query->latest()->paginate(20)->withQueryString();
        $events = Event::orderBy('starts_at', 'desc')->get();

        return view('admin.donations.index', compact('donations', 'events'));
    }

    public function show($id)
    {
        $donation = Donation::with('event')->findOrFail($id);
        return view('admin.donations.show', compact('donation'));
    }
}
