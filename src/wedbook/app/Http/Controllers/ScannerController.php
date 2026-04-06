<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    public function checkIn(Request $request)
    {
        $guest = Guest::where('qr_code', $request->qr_code)->first();
        
        if (!$guest) {
            return response()->json(['error' => 'Guest not found'], 404);
        }

        if ($guest->check_in_status) {
            return response()->json(['error' => 'Already checked in'], 400);
        }

        $guest->update([
            'check_in_status' => true,
            'check_in_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => "Welcome, {$guest->name}!",
            'guest' => $guest
        ]);
    }

    public function souvenir(Request $request)
    {
        $guest = Guest::where('qr_code', $request->qr_code)->first();
        
        if (!$guest) {
            return response()->json(['error' => 'Guest not found'], 404);
        }

        if (!$guest->check_in_status) {
            return response()->json(['error' => 'Guest must check in first'], 400);
        }

        if ($guest->souvenir_taken) {
            return response()->json(['error' => 'Souvenir already taken'], 400);
        }

        $guest->update([
            'souvenir_taken' => true,
            'souvenir_taken_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => "Souvenir taken by {$guest->name}!",
            'guest' => $guest
        ]);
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