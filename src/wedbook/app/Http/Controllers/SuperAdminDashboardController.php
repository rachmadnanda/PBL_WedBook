<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect jika bukan superadmin
        if ($user->role !== 'super_admin') {
            return redirect()->route('dashboard');
        }

        // Total users (admin + eo)
        $totalAdmins = User::where('role', 'admin')->where('email', '!=', 'superadmin@gmail.com')->count();
        $totalScanners = User::where('role', 'scanner')->count();
        $totalUsers = $totalAdmins + $totalScanners;

        // Total events pending approval
        $pendingEvents = Event::where('status', 'draft')->count();
        
        // Total events approved
        $approvedEvents = Event::where('status', 'published')->count();

        // Total events rejected
        $rejectedEvents = Event::where('status', 'archived')->count();

        // Recent pending events for approval
        $recentPendingEvents = Event::with('user')
            ->where('status', 'draft')
            ->latest()
            ->take(5)
            ->get();

        // Recent approved events (mock with actual latest events)
        $recentApprovedEvents = Event::with('user')
            ->where('status', 'published')
            ->latest()
            ->take(5)
            ->get();

        // Recent admins
        $recentAdmins = User::where('role', 'admin')
            ->where('email', '!=', 'superadmin@gmail.com')
            ->latest()
            ->take(5)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalAdmins', 'totalScanners', 'totalUsers',
            'pendingEvents', 'approvedEvents', 'rejectedEvents',
            'recentPendingEvents', 'recentApprovedEvents', 'recentAdmins'
        ));
    }

    /**
     * Show pending events for approval
     */
    public function pendingEvents()
    {
        $pendingEvents = Event::with('user')
            ->where('status', 'draft')
            ->latest()
            ->paginate(15);

        return view('superadmin.pending-events', compact('pendingEvents'));
    }

    /**
     * Approve an event
     */
    public function approveEvent(Event $event)
    {
        $event->status = 'published';
        $event->save();
        return redirect()->back()->with('success', 'Event approved successfully!');
    }

    /**
     * Reject an event
     */
    public function rejectEvent(Event $event)
    {
        $event->status = 'archived';
        $event->save();
        return redirect()->back()->with('success', 'Event rejected successfully!');
    }

    /**
     * Show all admins
     */
    public function admins()
    {
        $admins = User::where('role', 'admin')
            ->where('email', '!=', 'superadmin@gmail.com')
            ->with('events')
            ->latest()
            ->paginate(15);

        return view('superadmin.admins.index', compact('admins'));
    }
}
