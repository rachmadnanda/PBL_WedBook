<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventApprovalController extends Controller
{
    /**
     * Display a listing of pending events.
     */
    public function index()
    {
        $pendingEvents = Event::where('status', 'draft')->latest()->get();

        return view('admin.pending-events', compact('pendingEvents'));
    }

    /**
     * Approve an event.
     */
    public function approve($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'published';
        $event->save();

        return redirect()->back()->with('success', 'Event approved successfully.');
    }

    /**
     * Reject an event.
     */
    public function reject($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'archived';
        $event->save();

        return redirect()->back()->with('success', 'Event rejected successfully.');
    }
}
