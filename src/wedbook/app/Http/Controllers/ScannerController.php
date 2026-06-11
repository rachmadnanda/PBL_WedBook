<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventScanner;
use App\Models\Guest;
use App\Models\ScanLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScannerController extends Controller
{
    /**
     * Get the event assigned to current scanner
     */
    private function getAssignedEvent()
    {
        $assignment = EventScanner::where('user_id', Auth::id())->first();
        
        if (!$assignment) {
            abort(403, 'Anda tidak ditugaskan ke acara apa pun.');
        }
        
        return $assignment->event;
    }

    public function index()
    {
        $event = $this->getAssignedEvent();
        
        $totalGuests = $event->guests()->count();
        $checkedIn = $event->guests()->where('check_in_status', true)->count();
        $souvenirGiven = $event->guests()->where('souvenir_taken', true)->count();
        $pending = $totalGuests - $checkedIn;
        
        // Get recent scans from this event
        $recentScans = ScanLog::whereIn('guest_id', $event->guests()->pluck('id'))
            ->where('scanner_id', Auth::id())
            ->orderByDesc('scanned_at')
            ->limit(10)
            ->with('guest')
            ->get();
        
        return view('scanner.index', compact('event', 'totalGuests', 'checkedIn', 'souvenirGiven', 'pending', 'recentScans'));
    }

    /**
     * Single scan flow: Guest scans QR → marks check-in + souvenir received
     */
    public function checkIn(Request $request)
    {
        $event = $this->getAssignedEvent();
        
        $qrCode = $request->qr_code;
        if (filter_var($qrCode, FILTER_VALIDATE_URL) || str_contains($qrCode, '/guest/')) {
            $parts = explode('/guest/', $qrCode);
            $qrCode = end($parts);
            $qrCode = explode('?', $qrCode)[0];
        }
        
        $guest = Guest::where('qr_code', $qrCode)
            ->where('event_id', $event->id)
            ->first();

        if (!$guest) {
            return response()->json(['error' => 'Tamu tidak ditemukan di acara ini'], 404);
        }

        // Prevent double check-in
        if ($guest->check_in_status) {
            return response()->json(['error' => 'Tamu sudah lapor masuk sebelumnya'], 400);
        }

        // Single scan: both check-in and souvenir taken
        $guest->update([
            'check_in_status' => true,
            'check_in_at' => now(),
            'souvenir_taken' => true,
            'souvenir_taken_at' => now()
        ]);

        // Record scan log
        ScanLog::create([
            'guest_id' => $guest->id,
            'scanner_id' => Auth::id(),
            'scan_type' => 'check-in',
            'scanned_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => "Selamat datang, {$guest->name}! Suvenir diberikan.",
            'guest' => $guest,
            'category' => $guest->category
        ]);
    }

    /**
     * Kept for backward compatibility - same as checkIn
     */
    public function souvenir(Request $request)
    {
        return $this->checkIn($request);
    }

    public function scan(Request $request)
    {
        $event = $this->getAssignedEvent();
        
        $qrCode = $request->qr_code;
        if (filter_var($qrCode, FILTER_VALIDATE_URL) || str_contains($qrCode, '/guest/')) {
            $parts = explode('/guest/', $qrCode);
            $qrCode = end($parts);
            $qrCode = explode('?', $qrCode)[0];
        }
        
        $guest = Guest::where('qr_code', $qrCode)
            ->where('event_id', $event->id)
            ->first();

        if (!$guest) {
            return response()->json(['error' => 'Kode QR tidak valid'], 404);
        }

        return response()->json([
            'success' => true,
            'guest' => $guest,
            'check_in_status' => $guest->check_in_status,
            'souvenir_taken' => $guest->souvenir_taken
        ]);
    }
}