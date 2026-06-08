<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Evently</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Liberation+Serif&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #faf9f7; }
        .serif-font { font-family: 'Liberation Serif', serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-stone-900">

    <x-sidebar subtitle="Pengelola Acara" />

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-[#faf9f7]">

        {{-- Header --}}
        <header class="h-16 px-8 flex items-center justify-between flex-shrink-0 bg-white border-b border-stone-200/60">
            <div>
                <h1 class="text-lg font-bold text-stone-900">Laporan & Statistik</h1>
                <p class="text-xs text-stone-400">Analisis mendalam seluruh acara Anda</p>
            </div>
            <div class="flex items-center gap-3">
                {{-- Export semua tamu --}}
                <a href="{{ route('export.all-guests-excel') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold border border-stone-200 bg-white hover:border-stone-300 text-stone-700 transition-all">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Ekspor Semua Tamu
                </a>
                <div class="flex items-center gap-3 pl-3 border-l border-stone-200">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
                         style="background:#8b5a2b;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">

            {{-- ── Stat Cards Global ─────────────────────────── --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                <div class="bg-white rounded-2xl p-5 border border-stone-200/60"
                     style="border-top:4px solid #8b5a2b;">
                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-3">Total Acara</p>
                    <p class="text-5xl font-bold text-stone-900 leading-none">{{ $totalEvents }}</p>
                    <p class="text-xs text-stone-400 mt-2">acara dikelola</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-stone-200/60"
                     style="border-top:4px solid #8b5a2b;">
                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-3">Total Tamu</p>
                    <p class="text-5xl font-bold text-stone-900 leading-none">{{ number_format($totalGuests) }}</p>
                    <p class="text-xs text-stone-400 mt-2">tamu terdaftar</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-stone-200/60"
                     style="border-top:4px solid {{ $attendRate >= 80 ? '#10b981' : '#d1d5db' }};">
                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-3">Rata-rata Kehadiran</p>
                    <p class="text-5xl font-bold text-stone-900 leading-none">{{ $attendRate }}<span class="text-2xl">%</span></p>
                    <p class="text-xs mt-2 {{ $attendRate >= 80 ? 'text-emerald-500 font-bold' : 'text-stone-400' }}">
                        {{ number_format($totalCheckedIn) }} tamu hadir
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-stone-200/60"
                     style="border-top:4px solid #f59e0b;">
                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-3">Suvenir Diambil</p>
                    <p class="text-5xl font-bold text-stone-900 leading-none">{{ $souvenirRate }}<span class="text-2xl">%</span></p>
                    <p class="text-xs text-amber-500 font-bold mt-2">{{ number_format($totalSouvenir) }} dari total tamu</p>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

                {{-- Grafik Tren ───────────────────────────────── --}}
                <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/60 p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="w-1 h-4 rounded-full inline-block" style="background:#8b5a2b;"></span>
                        <h2 class="font-bold text-sm text-stone-900">Tren Acara & Tamu (12 Bulan Terakhir)</h2>
                    </div>
                    <canvas id="trendChart" height="120"></canvas>
                </div>

                {{-- Ringkasan Progress ────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-stone-200/60 p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="w-1 h-4 rounded-full inline-block" style="background:#8b5a2b;"></span>
                        <h2 class="font-bold text-sm text-stone-900">Ringkasan Keseluruhan</h2>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-stone-500 font-medium">Tingkat Kehadiran</span>
                                <span class="font-bold text-stone-900">{{ $attendRate }}%</span>
                            </div>
                            <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full bg-emerald-500" style="width:{{ $attendRate }}%"></div>
                            </div>
                            <p class="text-[10px] text-stone-400 mt-1">{{ number_format($totalCheckedIn) }} dari {{ number_format($totalGuests) }} tamu</p>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-stone-500 font-medium">Distribusi Suvenir</span>
                                <span class="font-bold text-stone-900">{{ $souvenirRate }}%</span>
                            </div>
                            <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full bg-amber-400" style="width:{{ $souvenirRate }}%"></div>
                            </div>
                            <p class="text-[10px] text-stone-400 mt-1">{{ number_format($totalSouvenir) }} dari {{ number_format($totalGuests) }} tamu</p>
                        </div>
                        <div class="pt-4 border-t border-stone-100 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-500">Total Acara</span>
                                <span class="font-bold text-stone-900">{{ $totalEvents }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-500">Total Tamu</span>
                                <span class="font-bold text-stone-900">{{ number_format($totalGuests) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-500">Tamu Hadir</span>
                                <span class="font-bold text-emerald-600">{{ number_format($totalCheckedIn) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-500">Suvenir Diambil</span>
                                <span class="font-bold text-amber-600">{{ number_format($totalSouvenir) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Tabel Per Acara ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-stone-200/60 overflow-hidden mb-5">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-1 h-4 rounded-full inline-block" style="background:#8b5a2b;"></span>
                        <h2 class="font-bold text-sm text-stone-900">Laporan Per Acara</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-stone-50 text-[10px] font-bold text-stone-400 uppercase tracking-widest border-b border-stone-100">
                                <th class="px-6 py-3">Nama Acara</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Lokasi</th>
                                <th class="px-6 py-3 text-center">Total Tamu</th>
                                <th class="px-6 py-3 text-center">Hadir</th>
                                <th class="px-6 py-3 text-center">Suvenir</th>
                                <th class="px-6 py-3 text-center">% Hadir</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-center">Ekspor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-50">
                            @forelse($events as $event)
                            @php
                                $rate = $event->guests_count > 0
                                    ? round(($event->checked_in_count / $event->guests_count) * 100)
                                    : 0;
                                $statusMap = [
                                    'published' => ['l'=>'Aktif',      'cls'=>'bg-emerald-100 text-emerald-700'],
                                    'active'    => ['l'=>'Aktif',      'cls'=>'bg-emerald-100 text-emerald-700'],
                                    'draft'     => ['l'=>'Draf',       'cls'=>'bg-stone-100 text-stone-500'],
                                    'pending'   => ['l'=>'Menunggu',   'cls'=>'bg-amber-100 text-amber-700'],
                                    'completed' => ['l'=>'Selesai',    'cls'=>'bg-blue-100 text-blue-700'],
                                    'cancelled' => ['l'=>'Dibatalkan', 'cls'=>'bg-red-100 text-red-600'],
                                ];
                                $ss = $statusMap[$event->status] ?? ['l'=>'—','cls'=>'bg-stone-100 text-stone-500'];
                            @endphp
                            <tr class="hover:bg-stone-50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-sm text-stone-900 truncate max-w-[200px]">{{ $event->title }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-stone-500">
                                    {{ $event->event_date->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-xs text-stone-500 truncate max-w-[150px]">
                                    {{ $event->venue_name }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-stone-900">
                                    {{ number_format($event->guests_count) }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-emerald-600">
                                    {{ number_format($event->checked_in_count) }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-amber-600">
                                    {{ number_format($event->souvenir_count) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <div class="w-16 bg-stone-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="h-1.5 rounded-full {{ $rate >= 80 ? 'bg-emerald-500' : 'bg-stone-400' }}"
                                                 style="width:{{ $rate }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-stone-700">{{ $rate }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $ss['cls'] }}">
                                        {{ $ss['l'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('export.guest-list-excel', $event) }}"
                                           title="Ekspor daftar tamu"
                                           class="w-7 h-7 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('export.checkin-report', $event) }}"
                                           title="Laporan kehadiran"
                                           class="w-7 h-7 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('export.comprehensive', $event) }}"
                                           title="Laporan lengkap"
                                           class="w-7 h-7 bg-stone-100 hover:bg-stone-200 text-stone-600 rounded-lg flex items-center justify-center transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-14 text-center">
                                    <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4" style="background:#f5ede0;">
                                        <svg class="w-7 h-7" style="color:#8b5a2b;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                        </svg>
                                    </div>
                                    <p class="text-stone-400 text-sm mb-3">Belum ada acara yang dibuat.</p>
                                    <a href="{{ route('events.create') }}"
                                       class="inline-flex items-center gap-2 px-4 py-2 text-white rounded-xl text-sm font-bold"
                                       style="background:#8b5a2b;">
                                        Buat Acara Pertama
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels    = @json(array_column($trendData, 'bulan'));
    const acaraData = @json(array_column($trendData, 'total_acara'));
    const tamuData  = @json(array_column($trendData, 'total_tamu'));

    const ctx = document.getElementById('trendChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Total Acara',
                    data: acaraData,
                    backgroundColor: 'rgba(139, 90, 43, 0.15)',
                    borderColor: '#8b5a2b',
                    borderWidth: 2,
                    borderRadius: 6,
                    type: 'bar',
                    yAxisID: 'y',
                },
                {
                    label: 'Total Tamu',
                    data: tamuData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.05)',
                    borderWidth: 2,
                    tension: 0.4,
                    type: 'line',
                    yAxisID: 'y1',
                    pointBackgroundColor: '#10b981',
                    pointRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    labels: {
                        font: { family: 'Manrope', size: 11 },
                        color: '#78716c',
                        boxWidth: 12,
                        boxHeight: 12,
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Manrope', size: 10 }, color: '#a8a29e' }
                },
                y: {
                    position: 'left',
                    grid: { color: '#f5f5f4' },
                    ticks: {
                        font: { family: 'Manrope', size: 10 },
                        color: '#a8a29e',
                        stepSize: 1,
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Acara',
                        font: { family: 'Manrope', size: 10 },
                        color: '#a8a29e'
                    }
                },
                y1: {
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        font: { family: 'Manrope', size: 10 },
                        color: '#a8a29e',
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Tamu',
                        font: { family: 'Manrope', size: 10 },
                        color: '#a8a29e'
                    }
                }
            }
        }
    });
</script>

</body>
</html>