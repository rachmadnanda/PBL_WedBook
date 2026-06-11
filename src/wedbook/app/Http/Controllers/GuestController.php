<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class GuestController extends Controller
{
    /**
     * Display a listing of the guests.
     */
    public function index(Request $request)
    {
        $query = Guest::whereHas('event', function($q) {
            $q->where('user_id', Auth::id());
        });

        // Filter by event if selected
        if ($request->has('event_id') && $request->event_id) {
            $query->where('event_id', $request->event_id);
        }

        $guests = $query->latest()->paginate(15);
        $events = Event::where('user_id', Auth::id())->get();

        return view('guests.index', compact('guests', 'events'));
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create(Request $request)
    {
        $events = Event::where('user_id', Auth::id())->get();
        $selectedEvent = $request->get('event_id');

        return view('guests.create', compact('events', 'selectedEvent'));
    }

    /**
     * Store a newly created guest in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);

        // Check if user owns the event
        $event = Event::find($validated['event_id']);
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $validated['qr_code'] = Str::random(32);
        $validated['invitation_sent'] = false;
        $validated['check_in_status'] = false;
        $validated['souvenir_taken'] = false;

        Guest::create($validated);

        return redirect()->route('guests.index', ['event_id' => $validated['event_id']])
            ->with('success', 'Tamu berhasil ditambahkan!');
    }

    /**
     * Display the specified guest.
     */
    public function show(Guest $guest)
    {
        if ($guest->event->user_id !== Auth::id()) {
            abort(403);
        }

        return view('guests.show', compact('guest'));
    }

    /**
     * Show the form for editing the specified guest.
     */
    public function edit(Guest $guest)
    {
        if ($guest->event->user_id !== Auth::id()) {
            abort(403);
        }

        $events = Event::where('user_id', Auth::id())->get();

        return view('guests.edit', compact('guest', 'events'));
    }

    /**
     * Update the specified guest in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        if ($guest->event->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.index')
            ->with('success', 'Tamu berhasil diperbarui!');
    }

    /**
     * Remove the specified guest from storage.
     */
    public function destroy(Guest $guest)
    {
        if ($guest->event->user_id !== Auth::id()) {
            abort(403);
        }

        $guest->delete();

        return redirect()->route('guests.index')
            ->with('success', 'Tamu berhasil dihapus!');
    }

    /**
     * Display guest RSVP page by QR code token (PUBLIC)
     */
    public function showByQr($qrCode)
    {
        $guest = Guest::where('qr_code', $qrCode)->first();

        if (!$guest) {
            abort(404, 'Undangan tidak ditemukan');
        }

        $event = $guest->event;
        $rsvp = $guest->rsvp()->first();

        return view('guests.rsvp', compact('guest', 'event', 'rsvp'));
    }

    /**
     * Toggle check-in status for guest (for scanner page).
     */
    public function toggleCheckIn(Guest $guest)
    {
        if ($guest->event->user_id !== Auth::id()) {
            abort(403);
        }

        $guest->update([
            'check_in_status' => !$guest->check_in_status,
            'check_in_at' => $guest->check_in_status ? null : now(),
        ]);

        $status = $guest->check_in_status ? 'dilaporkan masuk' : 'dilaporkan keluar';
        return back()->with('success', "Tamu {$guest->name} berhasil {$status}.");
    }

    /**
     * Toggle souvenir taken status for guest.
     */
    public function toggleSouvenir(Guest $guest)
    {
        if ($guest->event->user_id !== Auth::id()) {
            abort(403);
        }

        $guest->update([
            'souvenir_taken' => !$guest->souvenir_taken,
            'souvenir_taken_at' => $guest->souvenir_taken ? null : now(),
        ]);

        $status = $guest->souvenir_taken ? 'diambil' : 'dikembalikan';
        return back()->with('success', "Suvenir untuk {$guest->name} berhasil ditandai sebagai {$status}.");
    }

    /**
     * Show import form
     */
    public function importForm()
    {
        $events = Event::where('user_id', Auth::id())->get();
        return view('guests.import', compact('events'));
    }

    /**
     * Handle Excel import
     */
    public function import(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'event_id' => 'required|exists:events,id',
        ]);

        // Check if user owns the event
        $event = Event::find($validated['event_id']);
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $file = $request->file('file');
        $import = new \App\Imports\GuestImport($event);

        Excel::import($import, $file);

        $successfully = $import->successfullyImported;
        $errors = $import->errors;

        if (count($errors) > 0) {
            return redirect()->route('guests.index', ['event_id' => $event->id])
                ->with('success', "Berhasil mengimpor {$successfully} tamu!")
                ->with('errors', $errors);
        }

        return redirect()->route('guests.index', ['event_id' => $event->id])
            ->with('success', "Berhasil mengimpor {$successfully} tamu!");
    }
}