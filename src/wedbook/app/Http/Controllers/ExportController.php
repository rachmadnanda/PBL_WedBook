<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * Export guest list to CSV
     */
    public function guestListCsv($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $guests = $event->guests()->orderBy('name')->get();

        $filename = "guest-list-{$event->slug}-" . now()->format('YmdHis') . ".csv";

        return response()->streamDownload(function () use ($guests) {
            $handle = fopen('php://output', 'w');

            // Header
            fputcsv($handle, ['ID', 'Nama', 'Telepon', 'Email', 'Kategori', 'RSVP', 'Check-in', 'Souvenir', 'Waktu Check-in', 'Catatan']);

            // Data
            foreach ($guests as $guest) {
                fputcsv($handle, [
                    $guest->id,
                    $guest->name,
                    $guest->phone ?? '-',
                    $guest->email ?? '-',
                    $guest->category ?? '-',
                    $guest->is_attending ? 'Hadir' : 'Belum Konfirmasi',
                    $guest->check_in_status ? 'Ya' : 'Belum',
                    $guest->souvenir_taken ? 'Ya' : 'Belum',
                    $guest->check_in_at ? $guest->check_in_at->format('d/m/Y H:i') : '-',
                    $guest->notes ?? '-'
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Export check-in report to CSV
     */
    public function checkInReportCsv($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $guests = $event->guests()
            ->where('check_in_status', true)
            ->orderBy('check_in_at', 'desc')
            ->get();

        $filename = "check-in-report-{$event->slug}-" . now()->format('YmdHis') . ".csv";

        return response()->streamDownload(function () use ($guests) {
            $handle = fopen('php://output', 'w');

            // Header
            fputcsv($handle, ['Nama', 'Telepon', 'Waktu Check-in', 'Souvenir Diberikan', 'Catatan']);

            // Data
            foreach ($guests as $guest) {
                fputcsv($handle, [
                    $guest->name,
                    $guest->phone ?? '-',
                    $guest->check_in_at ? $guest->check_in_at->format('d/m/Y H:i:s') : '-',
                    $guest->souvenir_taken ? 'Ya' : 'Belum',
                    $guest->notes ?? '-'
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Export check-in report to PDF
     */
    public function checkInReportPdf($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $guests = $event->guests()
            ->where('check_in_status', true)
            ->orderBy('check_in_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.checkin-report', compact('event', 'guests'));
        $filename = "check-in-report-{$event->slug}-" . now()->format('YmdHis') . ".pdf";

        return $pdf->download($filename);
    }

    /**
     * Export souvenir distribution report to PDF
     */
    public function souvenirReportCsv($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        // All guests who received souvenir
        $guests = $event->guests()
            ->where('souvenir_taken', true)
            ->orderBy('souvenir_taken_at', 'desc')
            ->get();

        $filename = "souvenir-report-{$event->slug}-" . now()->format('YmdHis') . ".csv";

        return response()->streamDownload(function () use ($guests) {
            $handle = fopen('php://output', 'w');

            // Header
            fputcsv($handle, ['Nama', 'Telepon', 'Waktu Terima Souvenir', 'Status Check-in']);

            // Data
            foreach ($guests as $guest) {
                fputcsv($handle, [
                    $guest->name,
                    $guest->phone ?? '-',
                    $guest->souvenir_taken_at ? $guest->souvenir_taken_at->format('d/m/Y H:i:s') : '-',
                    $guest->check_in_status ? 'Sudah' : 'Belum'
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Export comprehensive report to CSV
     */
    public function comprehensiveReportCsv($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $guests = $event->guests()->orderBy('name')->get();

        $filename = "comprehensive-report-{$event->slug}-" . now()->format('YmdHis') . ".csv";

        return response()->streamDownload(function () use ($event, $guests) {
            $handle = fopen('php://output', 'w');

            // Event info
            fputcsv($handle, ['Event Report: ' . $event->title]);
            fputcsv($handle, ['Tanggal Event:', $event->event_date->format('d/m/Y')]);
            fputcsv($handle, ['Lokasi:', $event->venue_name]);
            fputcsv($handle, ['Tanggal Export:', now()->format('d/m/Y H:i:s')]);
            fputcsv($handle, []);

            // Statistics
            $totalGuests = $guests->count();
            $checkedIn = $guests->where('check_in_status', true)->count();
            $souvenirGiven = $guests->where('souvenir_taken', true)->count();
            $attendanceRate = $totalGuests > 0 ? round(($checkedIn / $totalGuests) * 100, 2) : 0;

            fputcsv($handle, ['STATISTIK']);
            fputcsv($handle, ['Total Tamu', 'Check-in', 'Souvenir Diberikan', 'Persentase Kehadiran']);
            fputcsv($handle, [$totalGuests, $checkedIn, $souvenirGiven, $attendanceRate . '%']);
            fputcsv($handle, []);

            // Guest details
            fputcsv($handle, ['DETAIL TAMU']);
            fputcsv($handle, ['ID', 'Nama', 'Telepon', 'Email', 'Check-in', 'Waktu Check-in', 'Souvenir', 'Waktu Souvenir', 'Catatan']);

            foreach ($guests as $guest) {
                fputcsv($handle, [
                    $guest->id,
                    $guest->name,
                    $guest->phone ?? '-',
                    $guest->email ?? '-',
                    $guest->check_in_status ? 'Ya' : 'Belum',
                    $guest->check_in_at ? $guest->check_in_at->format('d/m/Y H:i') : '-',
                    $guest->souvenir_taken ? 'Ya' : 'Belum',
                    $guest->souvenir_taken_at ? $guest->souvenir_taken_at->format('d/m/Y H:i') : '-',
                    $guest->notes ?? '-'
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Export comprehensive report to PDF
     */
    public function comprehensiveReportPdf($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $guests = $event->guests()->orderBy('name')->get();
        $totalGuests = $guests->count();
        $checkedIn = $guests->where('check_in_status', true)->count();
        $souvenirGiven = $guests->where('souvenir_taken', true)->count();
        $attendanceRate = $totalGuests > 0 ? round(($checkedIn / $totalGuests) * 100, 2) : 0;

        $pdf = Pdf::loadView('reports.pdf.comprehensive-report', compact('event', 'guests', 'totalGuests', 'checkedIn', 'souvenirGiven', 'attendanceRate'));
        $filename = "comprehensive-report-{$event->slug}-" . now()->format('YmdHis') . ".pdf";

        return $pdf->download($filename);
    }

    /**
     * Export guest list to Excel
     */
    public function guestListExcel($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $filename = "guest-list-{$event->slug}-" . now()->format('YmdHis') . ".xlsx";

        return Excel::download(new \App\Exports\GuestExport($event), $filename);
    }

    /**
     * Export all guests to Excel
     */
    public function allGuestsExcel()
    {
        $filename = "all-guests-" . now()->format('YmdHis') . ".xlsx";
        return Excel::download(new \App\Exports\AllGuestsExport(), $filename);
    }

    /**
     * Export guests by event to Excel
     */
    public function guestsByEventExcel($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->authorize('view', $event);

        $filename = "guests-{$event->slug}-" . now()->format('YmdHis') . ".xlsx";
        return Excel::download(new \App\Exports\GuestExport($event), $filename);
    }
}
