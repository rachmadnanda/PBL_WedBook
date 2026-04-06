<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\ScanLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    /**
     * Single scan flow: Guest scans QR → marks check-in + souvenir received
     */
    public function checkIn(Request $request)
    {
        $guest = Guest::where('qr_code', $request->qr_code)->first();

        if (!$guest) {
            return response()->json(['error' => 'Guest tidak ditemukan'], 404);
        }

        // Prevent double check-in
        if ($guest->check_in_status) {
            return response()->json(['error' => 'Tamu sudah check-in sebelumnya'], 400);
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
            'message' => "Selamat datang, {$guest->name}! Souvenir diberikan.",
            'guest' => $guest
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
        $guest = Guest::where('qr_code', $request->qr_code)->first();

        if (!$guest) {
            return response()->json(['error' => 'Invalid QR Code'], 404);
        }

        return response()->json([
            'success' => true,
            'guest' => $guest,
            'check_in_status' => $guest->check_in_status,
            'souvenir_taken' => $guest->souvenir_taken
        ]);
    }
}