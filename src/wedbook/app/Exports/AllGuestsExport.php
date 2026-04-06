<?php

namespace App\Exports;

use App\Models\Guest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AllGuestsExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Guest::with('event')->orderBy('name')->get()->map(function ($guest) {
            return [
                $guest->id,
                $guest->name,
                $guest->phone ?? '-',
                $guest->email ?? '-',
                $guest->event->title ?? '-',
                $guest->category ?? '-',
                $guest->is_attending ? 'Hadir' : 'Belum Konfirmasi',
                $guest->check_in_status ? 'Ya' : 'Belum',
                $guest->souvenir_taken ? 'Ya' : 'Belum',
                $guest->check_in_at ? $guest->check_in_at->format('d/m/Y H:i') : '-',
                $guest->notes ?? '-'
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'Telepon', 'Email', 'Event', 'Kategori', 'RSVP', 'Check-in', 'Souvenir', 'Waktu Check-in', 'Catatan'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '5c3e2a']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}
