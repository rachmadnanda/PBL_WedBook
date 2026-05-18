<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventApprovalController extends Controller
{
    /**
     * Display a listing of pending events.
     */
    public function index()
    {
        $pendingEvents = Event::whereIn('status', ['draft', 'pending'])->get();

        // Debug untuk memeriksa hasil query
        dd($pendingEvents);

        return view('admin.pending-events', compact('pendingEvents'));
    }

    /**
     * Approve an event.
     */
    public function approve($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'approved';
        $event->save();

        return redirect()->back()->with('success', 'Event approved successfully.');
    }

    /**
     * Reject an event.
     */
    public function reject($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'rejected';
        $event->save();

        return redirect()->back()->with('success', 'Event rejected successfully.');
    }
}