<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Member;
use App\Models\Volunteer;
use App\Models\PrayerRequest;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the current upcoming visit
        $upcoming = Event::upcoming()->first();

        // If there's an upcoming visit, get its stats
        // If not, fall back to zeros so the view doesn't break
        $visitRaised = $upcoming
            ? Donation::where('event_id', $upcoming->id)->where('status', 'success')->sum('amount')
            : 0;

        $visitDonations = $upcoming
            ? Donation::where('event_id', $upcoming->id)->where('status', 'success')->count()
            : 0;

        $visitVolunteers = $upcoming
            ? Volunteer::where('event_id', $upcoming->id)->count()
            : 0;

        // Members are global, not tied to visits
        $totalMembers = Member::active()->count();

        // General admin data
        $pendingPrayers = PrayerRequest::where('status', 'pending')->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        // Recent activity for the current visit
        $recentDonations = $upcoming
            ? Donation::where('event_id', $upcoming->id)->where('status', 'success')->latest()->take(5)->get()
            : collect();

        $recentMembers = Member::active()->latest()->take(5)->get();

        // Use an explicit array instead of compact() to ensure exact variable names
        return view('admin.dashboard', [
            'upcoming' => $upcoming,
            'visitRaised' => $visitRaised,
            'visitDonations' => $visitDonations,
            'visitVolunteers' => $visitVolunteers,
            'totalMembers' => $totalMembers,
            'pendingPrayers' => $pendingPrayers,
            'unreadMessages' => $unreadMessages,
            'recentDonations' => $recentDonations,
            'recentMembers' => $recentMembers,
        ]);
    }
}
