<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Show the landing page.
     */
    public function index(): View
    {
        $stats = [
            ['number' => '5000+', 'label' => 'Event Terselenggara'],
            ['number' => '100k+', 'label' => 'Tamu Terinvitasi'],
            ['number' => '98%', 'label' => 'Kepuasan Pengguna'],
            ['number' => '24/7', 'label' => 'Dukungan Admin'],
        ];

        $features = [
            [
                'icon' => 'fas fa-qrcode',
                'title' => 'QR Code Check-in',
                'description' => 'Sistem check-in menggunakan QR Code yang cepat, aman, dan efisien untuk acara Anda.'
            ],
            [
                'icon' => 'fas fa-users',
                'title' => 'Manajemen Tamu',
                'description' => 'Kelola data tamu dengan mudah, import dari Excel, dan lihat statistik real-time.'
            ],
            [
                'icon' => 'fas fa-chart-bar',
                'title' => 'Laporan Realtime',
                'description' => 'Monitor acara Anda secara langsung dengan dashboard analitik yang komprehensif.'
            ],
            [
                'icon' => 'fas fa-lock',
                'title' => 'Keamanan Terjamin',
                'description' => 'Sistem keamanan berlapis untuk melindungi data acara dan tamu Anda.'
            ],
        ];

        return view('landing', [
            'stats' => $stats,
            'features' => $features,
        ]);
    }

    /**
     * Show the gallery page.
     */
    public function gallery(): View
    {
        return view('gallery');
    }
}
