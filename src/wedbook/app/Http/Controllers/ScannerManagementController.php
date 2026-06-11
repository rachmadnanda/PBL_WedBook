<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventScanner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ScannerManagementController extends Controller
{
    /**
     * Display a listing of all scanner users assigned to the admin's events
     */
    public function index()
    {
        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');

        $scanners = User::where('role', 'scanner')
            ->whereHas('eventScanners', function($query) use ($adminEventIds) {
                $query->whereIn('event_id', $adminEventIds);
            })
            ->with(['eventScanners' => function($query) use ($adminEventIds) {
                $query->whereIn('event_id', $adminEventIds)->with('event');
            }])
            ->paginate(15);

        return view('scanners.index', compact('scanners'));
    }

    /**
     * Show the form for creating a new scanner user
     */
    public function create(Request $request)
    {
        $events = Event::where('user_id', Auth::id())->orderByDesc('event_date')->get();
        $preselectedEventId = $request->query('event_id');

        return view('scanners.create', compact('events', 'preselectedEventId'));
    }

    /**
     * Store a newly created scanner user in storage
     */
    public function store(Request $request)
    {
        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'event_id' => [
                'required',
                'exists:events,id',
                function ($attribute, $value, $fail) use ($adminEventIds) {
                    if (!$adminEventIds->contains($value)) {
                        $fail('Acara yang dipilih tidak valid atau bukan milik Anda.');
                    }
                }
            ],
        ]);

        // Create scanner user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'scanner',
        ]);

        // Assign to event
        EventScanner::create([
            'user_id' => $user->id,
            'event_id' => $validated['event_id'],
        ]);

        return redirect()->route('scanners.index')
            ->with('success', "Pemindai '{$user->name}' berhasil dibuat dan ditugaskan ke acara!");
    }

    /**
     * Display the specified scanner
     */
    public function show(User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');
        $hasAccess = $scanner->eventScanners()->whereIn('event_id', $adminEventIds)->exists();
        if (!$hasAccess) {
            abort(403);
        }

        $scanner->load(['eventScanners' => function($query) use ($adminEventIds) {
            $query->whereIn('event_id', $adminEventIds)->with('event');
        }, 'scanLogs.guest']);
        
        return view('scanners.show', compact('scanner'));
    }

    /**
     * Show the form for editing the specified scanner
     */
    public function edit(User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');
        $hasAccess = $scanner->eventScanners()->whereIn('event_id', $adminEventIds)->exists();
        if (!$hasAccess) {
            abort(403);
        }

        $events = Event::where('user_id', Auth::id())->orderByDesc('event_date')->get();
        $assignedEvent = $scanner->eventScanners()->whereIn('event_id', $adminEventIds)->first();

        return view('scanners.edit', compact('scanner', 'events', 'assignedEvent'));
    }

    /**
     * Update the specified scanner in storage
     */
    public function update(Request $request, User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');
        $hasAccess = $scanner->eventScanners()->whereIn('event_id', $adminEventIds)->exists();
        if (!$hasAccess) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $scanner->id,
            'password' => 'nullable|string|min:6',
            'event_id' => [
                'required',
                'exists:events,id',
                function ($attribute, $value, $fail) use ($adminEventIds) {
                    if (!$adminEventIds->contains($value)) {
                        $fail('Acara yang dipilih tidak valid atau bukan milik Anda.');
                    }
                }
            ],
        ]);

        $scanner->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($validated['password']) {
            $scanner->update(['password' => Hash::make($validated['password'])]);
        }

        // Update event assignment
        EventScanner::updateOrCreate(
            ['user_id' => $scanner->id],
            ['event_id' => $validated['event_id']]
        );

        return redirect()->route('scanners.show', $scanner)
            ->with('success', 'Pemindai berhasil diperbarui!');
    }

    /**
     * Remove the specified scanner from storage
     */
    public function destroy(User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');
        $hasAccess = $scanner->eventScanners()->whereIn('event_id', $adminEventIds)->exists();
        if (!$hasAccess) {
            abort(403);
        }

        $name = $scanner->name;

        // Delete event scanner assignments
        EventScanner::where('user_id', $scanner->id)->delete();

        // Delete user
        $scanner->delete();

        return redirect()->route('scanners.index')
            ->with('success', "Pemindai '{$name}' berhasil dihapus.");
    }

    /**
     * Reassign scanner to different event
     */
    public function reassign(Request $request, User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $adminEventIds = Event::where('user_id', Auth::id())->pluck('id');
        $hasAccess = $scanner->eventScanners()->whereIn('event_id', $adminEventIds)->exists();
        if (!$hasAccess) {
            abort(403);
        }

        $validated = $request->validate([
            'event_id' => [
                'required',
                'exists:events,id',
                function ($attribute, $value, $fail) use ($adminEventIds) {
                    if (!$adminEventIds->contains($value)) {
                        $fail('Acara yang dipilih tidak valid atau bukan milik Anda.');
                    }
                }
            ],
        ]);

        EventScanner::updateOrCreate(
            ['user_id' => $scanner->id],
            ['event_id' => $validated['event_id']]
        );

        return redirect()->route('scanners.show', $scanner)
            ->with('success', 'Pemindai berhasil ditugaskan kembali ke acara baru!');
    }
}
