<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuestTemplateExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            ['Budi Santoso', '08123456789', 'budi@mail.com', 'VIP', 'Teman SMA'],
            ['Sari Dewi', '08987654321', 'sari@mail.com', 'Reguler', 'Teman Kantor']
        ];
    }

    public function headings(): array
    {
        return ['name', 'phone', 'email', 'category', 'notes'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '5C3E2A']],
            ],
        ];
    }
}
