<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\InvitationTemplate;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect superadmin to superadmin dashboard
        if ($user->role === 'super_admin') {
            return redirect()->route('superadmin.dashboard');
        }

        // Redirect scanner to scanner interface
        if ($user->role === 'scanner') {
            return redirect()->route('scanner.index');
        }

        // Total events milik user
        $totalEvents = Event::where('user_id', $user->id)->count();

        // Total guests dari semua events user
        $totalGuests = Guest::whereHas('event', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        // Total check-in
        $totalCheckIns = Guest::whereHas('event', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('check_in_status', true)->count();

        // Total souvenir diambil
        $totalSouvenirs = Guest::whereHas('event', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('souvenir_taken', true)->count();

        $attendanceRate = $totalGuests > 0 ? round(($totalCheckIns / $totalGuests) * 100) : 0;

        $totalTemplates = InvitationTemplate::whereHas('event', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        // Recent events
        $recentEvents = Event::where('user_id', $user->id)
            ->withCount([
                'guests',
                'guests as checked_in_guests_count' => fn ($query) => $query->where('check_in_status', true),
                'invitationTemplates',
            ])
            ->latest()
            ->take(5)
            ->get();

        // Recent guests
        $recentGuests = Guest::whereHas('event', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with('event')
        ->latest()
        ->take(10)
        ->get();

        return view('dashboard', compact(
            'totalEvents', 'totalGuests', 'totalCheckIns',
            'totalSouvenirs', 'attendanceRate', 'totalTemplates',
            'recentEvents', 'recentGuests'
        ));
    }
}
