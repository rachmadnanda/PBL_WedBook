<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role === 'super_admin';

        // ── Semua event milik user ─────────────────────────────
        $eventsQuery = Event::query()->with('user');
        if (!$isSuperAdmin) {
            $eventsQuery->where('user_id', $user->id);
        }

        $events = $eventsQuery
            ->withCount([
                'guests',
                'guests as checked_in_count' => fn($q) => $q->where('check_in_status', true),
                'guests as souvenir_count'    => fn($q) => $q->where('souvenir_taken', true),
            ])
            ->latest()
            ->get();

        // ── Statistik global ───────────────────────────────────
        $totalEvents    = $events->count();
        $totalGuests    = $events->sum('guests_count');
        $totalCheckedIn = $events->sum('checked_in_count');
        $totalSouvenir  = $events->sum('souvenir_count');
        $attendRate     = $totalGuests > 0 ? round(($totalCheckedIn / $totalGuests) * 100) : 0;
        $souvenirRate   = $totalGuests > 0 ? round(($totalSouvenir  / $totalGuests) * 100) : 0;

        // ── Tren per bulan (12 bulan terakhir) ────────────────
        $trendData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            
            $monthEventsQuery = Event::query()
                ->whereYear('event_date', $month->year)
                ->whereMonth('event_date', $month->month);

            if (!$isSuperAdmin) {
                $monthEventsQuery->where('user_id', $user->id);
            }

            $monthEvents = $monthEventsQuery
                ->withCount('guests')
                ->get();

            $trendData[] = [
                'bulan'       => $month->locale('id')->translatedFormat('M Y'),
                'total_acara' => $monthEvents->count(),
                'total_tamu'  => $monthEvents->sum('guests_count'),
            ];
        }

        // ── Event yang dipilih untuk detail (opsional) ────────
        $selectedEventId = $request->get('event_id');
        $selectedEvent   = null;
        $detailGuests    = collect();

        if ($selectedEventId) {
            $selectedEventQuery = Event::query()->where('id', $selectedEventId);
            if (!$isSuperAdmin) {
                $selectedEventQuery->where('user_id', $user->id);
            }

            $selectedEvent = $selectedEventQuery->firstOrFail();

            $detailGuests = Guest::where('event_id', $selectedEventId)
                ->orderBy('name')
                ->get();
        }

        if ($isSuperAdmin) {
            return view('superadmin.laporan', compact(
                'events',
                'totalEvents',
                'totalGuests',
                'totalCheckedIn',
                'totalSouvenir',
                'attendRate',
                'souvenirRate',
                'trendData'
            ));
        }

        return view('laporan.index', compact(
            'events',
            'totalEvents',
            'totalGuests',
            'totalCheckedIn',
            'totalSouvenir',
            'attendRate',
            'souvenirRate',
            'trendData',
            'selectedEvent',
            'detailGuests'
        ));
    }
}