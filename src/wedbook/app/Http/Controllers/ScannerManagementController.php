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
     * Display a listing of all scanner users
     */
    public function index()
    {
        $scanners = User::where('role', 'scanner')
            ->with(['eventScanners' => function($query) {
                $query->with('event');
            }])
            ->paginate(15);

        return view('admin.scanners.index', compact('scanners'));
    }

    /**
     * Show the form for creating a new scanner user
     */
    public function create(Request $request)
    {
        $events = Event::orderByDesc('event_date')->get();
        $preselectedEventId = $request->query('event_id');

        return view('admin.scanners.create', compact('events', 'preselectedEventId'));
    }

    /**
     * Store a newly created scanner user in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'event_id' => 'required|exists:events,id',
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

        return redirect()->route('admin.scanners.index')
            ->with('success', "Scanner '{$user->name}' created and assigned to event successfully!");
    }

    /**
     * Display the specified scanner
     */
    public function show(User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $scanner->load(['eventScanners.event', 'scanLogs.guest']);
        
        return view('admin.scanners.show', compact('scanner'));
    }

    /**
     * Show the form for editing the specified scanner
     */
    public function edit(User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $events = Event::orderByDesc('event_date')->get();
        $assignedEvent = $scanner->eventScanners()->first();

        return view('admin.scanners.edit', compact('scanner', 'events', 'assignedEvent'));
    }

    /**
     * Update the specified scanner in storage
     */
    public function update(Request $request, User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $scanner->id,
            'password' => 'nullable|string|min:6',
            'event_id' => 'required|exists:events,id',
        ]);

        $scanner->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($validated['password']) {
            $scanner->update(['password' => Hash::make($validated['password'])]);
        }

        // Update event assignment
        EventScanner::where('user_id', $scanner->id)->update([
            'event_id' => $validated['event_id']
        ]);

        return redirect()->route('admin.scanners.show', $scanner)
            ->with('success', 'Scanner updated successfully!');
    }

    /**
     * Remove the specified scanner from storage
     */
    public function destroy(User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $name = $scanner->name;

        // Delete event scanner assignments
        EventScanner::where('user_id', $scanner->id)->delete();

        // Delete user
        $scanner->delete();

        return redirect()->route('admin.scanners.index')
            ->with('success', "Scanner '{$name}' has been deleted.");
    }

    /**
     * Reassign scanner to different event
     */
    public function reassign(Request $request, User $scanner)
    {
        if ($scanner->role !== 'scanner') {
            abort(404);
        }

        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
        ]);

        EventScanner::where('user_id', $scanner->id)->update([
            'event_id' => $validated['event_id']
        ]);

        return redirect()->route('admin.scanners.show', $scanner)
            ->with('success', 'Scanner reassigned to new event successfully!');
    }
}
