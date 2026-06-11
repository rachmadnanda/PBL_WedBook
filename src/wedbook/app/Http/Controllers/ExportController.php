<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * Verifikasi akses user ke event.
     */
    private function verifyEventAccess(Event $event): void
    {
        $user = Auth::user();
        if ($user->role === 'super_admin') return;
        if ($event->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke acara ini.');
        }
    }

    /**
     * Helper: buat response CSV
     * Pakai SEMICOLON (;) sebagai delimiter agar Excel Indonesia baca kolom terpisah
     * + BOM UTF-8 agar karakter Indonesia terbaca benar
     */
    private function csvResponse(string $filename, callable $writer): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function () use ($writer) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 — wajib agar karakter Indonesia terbaca di Excel
            fputs($handle, "\xEF\xBB\xBF");

            $writer($handle);
            fclose($handle);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Helper tulis satu baris CSV dengan separator ;
     */
    private function putRow($handle, array $row): void
    {
        // Escape tanda kutip, bungkus tiap cell dengan kutip,
        // pisahkan dengan titik koma (format Excel Indonesia)
        $cells = array_map(function ($val) {
            $val = str_replace('"', '""', (string) $val);
            return '"' . $val . '"';
        }, $row);

        fwrite($handle, implode(';', $cells) . "\r\n");
    }

    // ──────────────────────────────────────────────────────────

    /**
     * Ekspor daftar tamu ke CSV
     */
    public function guestListCsv($eventId)
    {
        $event    = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        $guests   = $event->guests()->orderBy('name')->get();
        $filename = 'daftar-tamu-' . $event->slug . '-' . now()->format('YmdHis') . '.csv';

        return $this->csvResponse($filename, function ($handle) use ($guests) {
            $this->putRow($handle, ['ID', 'Nama', 'Telepon', 'Email', 'Kategori', 'RSVP', 'Lapor Masuk', 'Suvenir', 'Waktu Lapor Masuk', 'Catatan']);

            foreach ($guests as $g) {
                $this->putRow($handle, [
                    $g->id,
                    $g->name,
                    $g->phone    ?? '-',
                    $g->email    ?? '-',
                    $g->category ?? '-',
                    $g->is_attending ? 'Hadir' : 'Belum Konfirmasi',
                    $g->check_in_status ? 'Ya' : 'Belum',
                    $g->souvenir_taken  ? 'Ya' : 'Belum',
                    $g->check_in_at ? $g->check_in_at->format('d/m/Y H:i') : '-',
                    $g->notes ?? '-',
                ]);
            }
        });
    }

    /**
     * Ekspor laporan kehadiran ke CSV
     */
    public function checkInReportCsv($eventId)
    {
        $event    = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        $guests   = $event->guests()->where('check_in_status', true)->orderBy('check_in_at', 'desc')->get();
        $filename = 'laporan-kehadiran-' . $event->slug . '-' . now()->format('YmdHis') . '.csv';

        return $this->csvResponse($filename, function ($handle) use ($event, $guests) {
            $this->putRow($handle, ['Acara:', $event->title]);
            $this->putRow($handle, ['Tanggal:', $event->event_date->format('d/m/Y')]);
            $this->putRow($handle, ['Total Hadir:', $guests->count()]);
            $this->putRow($handle, []);

            if ($guests->isEmpty()) {
                $this->putRow($handle, ['Belum ada tamu yang lapor masuk.']);
                return;
            }

            $this->putRow($handle, ['Nama', 'Telepon', 'Waktu Lapor Masuk', 'Suvenir Diambil', 'Catatan']);
            foreach ($guests as $g) {
                $this->putRow($handle, [
                    $g->name,
                    $g->phone ?? '-',
                    $g->check_in_at ? $g->check_in_at->format('d/m/Y H:i:s') : '-',
                    $g->souvenir_taken ? 'Ya' : 'Belum',
                    $g->notes ?? '-',
                ]);
            }
        });
    }

    /**
     * Ekspor laporan suvenir ke CSV
     */
    public function souvenirReportCsv($eventId)
    {
        $event    = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        $guests   = $event->guests()->where('souvenir_taken', true)->orderBy('souvenir_taken_at', 'desc')->get();
        $filename = 'laporan-suvenir-' . $event->slug . '-' . now()->format('YmdHis') . '.csv';

        return $this->csvResponse($filename, function ($handle) use ($event, $guests) {
            $this->putRow($handle, ['Acara:', $event->title]);
            $this->putRow($handle, ['Total Suvenir Diambil:', $guests->count()]);
            $this->putRow($handle, []);

            if ($guests->isEmpty()) {
                $this->putRow($handle, ['Belum ada tamu yang mengambil suvenir.']);
                return;
            }

            $this->putRow($handle, ['Nama', 'Telepon', 'Waktu Ambil Suvenir', 'Status Lapor Masuk']);
            foreach ($guests as $g) {
                $this->putRow($handle, [
                    $g->name,
                    $g->phone ?? '-',
                    $g->souvenir_taken_at ? $g->souvenir_taken_at->format('d/m/Y H:i:s') : '-',
                    $g->check_in_status ? 'Sudah' : 'Belum',
                ]);
            }
        });
    }

    /**
     * Ekspor laporan lengkap ke CSV
     */
    public function comprehensiveReportCsv($eventId)
    {
        $event    = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        $guests   = $event->guests()->orderBy('name')->get();
        $filename = 'laporan-lengkap-' . $event->slug . '-' . now()->format('YmdHis') . '.csv';

        return $this->csvResponse($filename, function ($handle) use ($event, $guests) {
            $total   = $guests->count();
            $hadir   = $guests->where('check_in_status', true)->count();
            $suvenir = $guests->where('souvenir_taken', true)->count();
            $rate    = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

            $this->putRow($handle, ['LAPORAN ACARA: ' . strtoupper($event->title)]);
            $this->putRow($handle, ['Tanggal Acara', $event->event_date->format('d/m/Y')]);
            $this->putRow($handle, ['Lokasi', $event->venue_name]);
            $this->putRow($handle, ['Diekspor pada', now()->format('d/m/Y H:i:s')]);
            $this->putRow($handle, []);

            $this->putRow($handle, ['RINGKASAN STATISTIK']);
            $this->putRow($handle, ['Total Tamu', 'Sudah Hadir', 'Suvenir Diambil', 'Tingkat Kehadiran']);
            $this->putRow($handle, [$total, $hadir, $suvenir, $rate . '%']);
            $this->putRow($handle, []);

            if ($guests->isEmpty()) {
                $this->putRow($handle, ['Belum ada data tamu.']);
                return;
            }

            $this->putRow($handle, ['DETAIL TAMU']);
            $this->putRow($handle, ['ID', 'Nama', 'Telepon', 'Email', 'Lapor Masuk', 'Waktu Lapor Masuk', 'Suvenir', 'Waktu Suvenir', 'Catatan']);

            foreach ($guests as $g) {
                $this->putRow($handle, [
                    $g->id,
                    $g->name,
                    $g->phone ?? '-',
                    $g->email ?? '-',
                    $g->check_in_status ? 'Ya' : 'Belum',
                    $g->check_in_at ? $g->check_in_at->format('d/m/Y H:i') : '-',
                    $g->souvenir_taken ? 'Ya' : 'Belum',
                    $g->souvenir_taken_at ? $g->souvenir_taken_at->format('d/m/Y H:i') : '-',
                    $g->notes ?? '-',
                ]);
            }
        });
    }

    /**
     * Ekspor daftar tamu ke Excel (per acara)
     */
    public function guestListExcel($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        return Excel::download(
            new \App\Exports\GuestExport($event),
            'daftar-tamu-' . $event->slug . '-' . now()->format('YmdHis') . '.xlsx'
        );
    }

    /**
     * Ekspor semua tamu ke Excel
     */
    public function allGuestsExcel()
    {
        return Excel::download(
            new \App\Exports\AllGuestsExport(),
            'semua-tamu-' . now()->format('YmdHis') . '.xlsx'
        );
    }

    /**
     * Ekspor tamu per acara ke Excel
     */
    public function guestsByEventExcel($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        return Excel::download(
            new \App\Exports\GuestExport($event),
            'tamu-' . $event->slug . '-' . now()->format('YmdHis') . '.xlsx'
        );
    }

    /**
     * Unduh templat Excel kosong untuk impor tamu
     */
    public function guestTemplateExcel()
    {
        return Excel::download(
            new \App\Exports\GuestTemplateExport(),
            'template-impor-tamu.xlsx'
        );
    }

    /**
     * Ekspor laporan check-in ke PDF
     */
    public function checkInReportPdf($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        $guests = $event->guests()->where('check_in_status', true)->orderBy('check_in_at', 'desc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.checkin-report', compact('event', 'guests'));
        return $pdf->download('laporan-kehadiran-' . $event->slug . '-' . now()->format('YmdHis') . '.pdf');
    }

    /**
     * Ekspor laporan komprehensif ke PDF
     */
    public function comprehensiveReportPdf($eventId)
    {
        $event = Event::findOrFail($eventId);
        $this->verifyEventAccess($event);
        
        $guests = $event->guests()->orderBy('name')->get();
        $totalGuests = $guests->count();
        $checkedIn = $guests->where('check_in_status', true)->count();
        $souvenirGiven = $guests->where('souvenir_taken', true)->count();
        $attendanceRate = $totalGuests > 0 ? round(($checkedIn / $totalGuests) * 100) : 0;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.comprehensive-report', compact(
            'event', 'guests', 'totalGuests', 'checkedIn', 'souvenirGiven', 'attendanceRate'
        ));
        return $pdf->download('laporan-lengkap-' . $event->slug . '-' . now()->format('YmdHis') . '.pdf');
    }
}