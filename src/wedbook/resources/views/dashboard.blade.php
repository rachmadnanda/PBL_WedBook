<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor — Evently</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:        #8B5A2B;
            --brand-hover:  #7A4F25;
            --brand-light:  #F5EDE0;
            --brand-border: #D6C4A8;
            --page-bg:      #FAF9F7;
            --card-bg:      #FFFFFF;
            --border:       #E7E5E4;
            --border-subtle:#F5F5F4;
            --text-main:    #1C1917;
            --text-muted:   #78716C;
            --text-hint:    #A8A29E;
            --c-pernikahan: #EC4899; --c-pernikahan-bg: #FDF2F8;
            --c-graduation: #3B82F6; --c-graduation-bg: #EFF6FF;
            --c-ulang-tahun:#F97316; --c-ulang-tahun-bg:#FFF7ED;
            --c-seminar:    #22C55E; --c-seminar-bg:    #F0FDF4;
            --c-rapat:      #8B5CF6; --c-rapat-bg:      #F5F3FF;
        }
        * { font-family: 'Manrope', sans-serif; }
        body { background: var(--page-bg); color: var(--text-main); }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
        .stat-card { transition: box-shadow .2s, transform .2s; }
        .stat-card:hover { box-shadow: 0 8px 24px -8px rgba(0,0,0,.12); transform: translateY(-2px); }
        .row-hover:hover { background: var(--brand-light); cursor: pointer; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <x-sidebar subtitle="Pengelola Acara" />

    <main class="flex-1 flex flex-col h-full overflow-hidden" style="background:var(--page-bg);">

        {{-- ══ Tajuk ══════════════════════════════════════════ --}}
        <header class="h-16 px-8 flex items-center justify-between flex-shrink-0 bg-white"
                style="border-bottom:1px solid var(--border);">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--brand);">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <h1 class="text-lg font-bold leading-tight" style="color:var(--text-main);">
                    Selamat Datang, {{ Str::words(Auth::user()->name, 2, '') }}!
                </h1>
            </div>
            <div class="flex items-center gap-2">

                {{-- Tombol Tambah Tamu --}}
                <a href="{{ route('guests.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all hover:opacity-80"
                   style="border:1px solid var(--border); background:#fff; color:var(--text-main);">
                    <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                    </svg>
                    Tambah Tamu
                </a>

                {{-- Tombol Buat Acara --}}
                <a href="{{ route('events.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-white transition-all hover:opacity-90"
                   style="background:var(--brand);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Acara
                </a>

                {{-- Info Pengguna --}}
                <div class="flex items-center gap-3 pl-3" style="border-left:1px solid var(--border);">
                    <div class="text-right">
                        <p class="text-sm font-bold" style="color:var(--text-main);">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">
                            @php
                                echo match(Auth::user()->role ?? '') {
                                    'admin'       => 'Pengelola',
                                    'super_admin' => 'Admin Utama',
                                    'scanner'     => 'Petugas Pindai',
                                    default       => 'Pengguna'
                                };
                            @endphp
                        </p>
                    </div>
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                         style="background:var(--brand);">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">

            {{-- ══ 4 Kartu Statistik ══════════════════════════ --}}
            @php $attendRate = $totalGuests > 0 ? round(($totalCheckIns / $totalGuests) * 100) : 0; @endphp
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                {{-- Kartu 1: Total Acara → klik ke daftar acara --}}
                <a href="{{ route('events.index') }}"
                   class="stat-card rounded-2xl p-5 block"
                   style="background:var(--card-bg); border:1px solid var(--border); border-top:4px solid var(--brand);">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Total Acara</p>
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:var(--brand-light);">
                            <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ $totalEvents }}</p>
                    <p class="text-xs mt-2" style="color:var(--text-hint);">acara dikelola →</p>
                </a>

                {{-- Kartu 2: Total Tamu → klik ke daftar tamu --}}
                <a href="{{ route('guests.index') }}"
                   class="stat-card rounded-2xl p-5 block"
                   style="background:var(--card-bg); border:1px solid var(--border); border-top:4px solid var(--brand);">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Total Tamu</p>
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:var(--brand-light);">
                            <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ number_format($totalGuests) }}</p>
                    <p class="text-xs mt-2" style="color:var(--text-hint);">tamu terdaftar →</p>
                </a>

                {{-- Kartu 3: Sudah Hadir → klik ke laporan --}}
                @php $borderHadir = $attendRate >= 80 ? '#10b981' : 'var(--border)'; @endphp
                <a href="{{ route('laporan.index') }}"
                   class="stat-card rounded-2xl p-5 block"
                   style="background:var(--card-bg); border:1px solid var(--border); border-top:4px solid {{ $borderHadir }};">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Sudah Hadir</p>
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                             style="background:{{ $attendRate >= 80 ? '#d1fae5' : '#f5f5f4' }};">
                            <svg class="w-4 h-4" style="color:{{ $attendRate >= 80 ? '#10b981' : '#a8a29e' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ number_format($totalCheckIns) }}</p>
                    <p class="text-xs mt-2" style="color:{{ $attendRate >= 80 ? '#10b981' : 'var(--text-hint)' }}; font-weight:{{ $attendRate >= 80 ? '700' : '400' }};">
                        {{ $attendRate }}% kehadiran →
                    </p>
                </a>

                {{-- Kartu 4: Suvenir → klik ke laporan --}}
                <a href="{{ route('laporan.index') }}"
                   class="stat-card rounded-2xl p-5 block"
                   style="background:var(--card-bg); border:1px solid var(--border); border-top:4px solid #f59e0b;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Suvenir Diambil</p>
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:#fffbeb;">
                            <svg class="w-4 h-4" style="color:#f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1014.625 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 109.375 7.5H12m0 0H7.875M12 7.5h4.125M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ number_format($totalSouvenirs) }}</p>
                    <p class="text-xs mt-2 font-bold" style="color:#f59e0b;">dari total tamu →</p>
                </a>

            </div>

            {{-- ══ Konten Utama ══════════════════════════════ --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- Acara Terbaru ─────────────────────────── --}}
                <div class="lg:col-span-2 rounded-2xl overflow-hidden"
                     style="background:var(--card-bg); border:1px solid var(--border);">
                    <div class="px-6 py-4 flex items-center justify-between"
                         style="border-bottom:1px solid var(--border);">
                        <div class="flex items-center gap-2">
                            <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                            <h3 class="font-bold text-sm" style="color:var(--text-main);">Acara Terbaru</h3>
                        </div>
                        <a href="{{ route('events.index') }}"
                           class="text-[10px] font-bold uppercase tracking-widest hover:opacity-70"
                           style="color:var(--brand);">Lihat Semua →</a>
                    </div>

                    <div>
                        @forelse($recentEvents as $event)
                        @php
                            $tv = strtolower($event->type ?? $event->event_type ?? '');
                            $eventMeta = [
                                'pernikahan'  => ['svg'=>'heart',     'bg'=>'var(--c-pernikahan-bg)', 'color'=>'var(--c-pernikahan)'],
                                'wedding'     => ['svg'=>'heart',     'bg'=>'var(--c-pernikahan-bg)', 'color'=>'var(--c-pernikahan)'],
                                'graduation'  => ['svg'=>'academic',  'bg'=>'var(--c-graduation-bg)', 'color'=>'var(--c-graduation)'],
                                'wisuda'      => ['svg'=>'academic',  'bg'=>'var(--c-graduation-bg)', 'color'=>'var(--c-graduation)'],
                                'ulang_tahun' => ['svg'=>'cake',      'bg'=>'var(--c-ulang-tahun-bg)','color'=>'var(--c-ulang-tahun)'],
                                'birthday'    => ['svg'=>'cake',      'bg'=>'var(--c-ulang-tahun-bg)','color'=>'var(--c-ulang-tahun)'],
                                'seminar'     => ['svg'=>'screen',    'bg'=>'var(--c-seminar-bg)',    'color'=>'var(--c-seminar)'],
                                'rapat'       => ['svg'=>'users',     'bg'=>'var(--c-rapat-bg)',      'color'=>'var(--c-rapat)'],
                                'meeting'     => ['svg'=>'users',     'bg'=>'var(--c-rapat-bg)',      'color'=>'var(--c-rapat)'],
                            ];
                            $em = $eventMeta[$tv] ?? ['svg'=>'calendar','bg'=>'var(--brand-light)','color'=>'var(--brand)'];
                            $statusMap = [
                                'published' => ['l'=>'Aktif',      'bg'=>'#d1fae5','color'=>'#065f46'],
                                'active'    => ['l'=>'Aktif',      'bg'=>'#d1fae5','color'=>'#065f46'],
                                'draft'     => ['l'=>'Draf',       'bg'=>'#f5f5f4','color'=>'#78716c'],
                                'pending'   => ['l'=>'Menunggu',   'bg'=>'#fef3c7','color'=>'#92400e'],
                                'completed' => ['l'=>'Selesai',    'bg'=>'#f5ede0','color'=>'#6b4f2e'],
                                'cancelled' => ['l'=>'Dibatalkan', 'bg'=>'#fee2e2','color'=>'#991b1b'],
                            ];
                            $ss = $statusMap[$event->status] ?? ['l'=>'—','bg'=>'#f5f5f4','color'=>'#78716c'];
                        @endphp
                        <a href="{{ route('events.show', $event) }}"
                           class="row-hover px-6 py-4 transition-colors flex items-center gap-3"
                           style="border-bottom:1px solid var(--border-subtle); display:flex;">
                            {{-- Ikon tipe acara --}}
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                                 style="background:{{ $em['bg'] }};">
                                @if($em['svg'] === 'heart')
                                <svg class="w-4 h-4" style="color:{{ $em['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                @elseif($em['svg'] === 'academic')
                                <svg class="w-4 h-4" style="color:{{ $em['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/></svg>
                                @elseif($em['svg'] === 'cake')
                                <svg class="w-4 h-4" style="color:{{ $em['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.125-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.049 1.837 2.127v1.009c0 .28-.293.436-.523.27a23.99 23.99 0 01-3.477-2.397 24.006 24.006 0 01-3 0 23.99 23.99 0 01-3.477 2.397c-.23.166-.523.01-.523-.27V15.26c0-1.078.768-1.968 1.837-2.126A48.159 48.159 0 016 12.75"/></svg>
                                @elseif($em['svg'] === 'screen')
                                <svg class="w-4 h-4" style="color:{{ $em['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3"/></svg>
                                @elseif($em['svg'] === 'users')
                                <svg class="w-4 h-4" style="color:{{ $em['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                                @else
                                <svg class="w-4 h-4" style="color:{{ $em['color'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-sm truncate" style="color:var(--text-main);">{{ $event->title }}</p>
                                <p class="text-xs mt-0.5 flex items-center gap-3" style="color:var(--text-hint);">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                        {{ $event->event_date->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="flex items-center gap-1 truncate">
                                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        {{ $event->venue_name }}
                                    </span>
                                </p>
                            </div>
                            <span class="flex-shrink-0 px-2.5 py-1 rounded-full text-[10px] font-bold"
                                  style="background:{{ $ss['bg'] }}; color:{{ $ss['color'] }};">
                                {{ $ss['l'] }}
                            </span>
                        </a>
                        @empty
                        <div class="px-6 py-14 text-center">
                            <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4"
                                 style="background:var(--brand-light);">
                                <svg class="w-7 h-7" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                </svg>
                            </div>
                            <p class="text-sm mb-4" style="color:var(--text-hint);">Belum ada acara yang dibuat.</p>
                            <a href="{{ route('events.create') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 text-white rounded-xl text-sm font-bold hover:opacity-90"
                               style="background:var(--brand);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Buat Acara Pertama
                            </a>
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- Kolom Kanan ───────────────────────────── --}}
                <div class="flex flex-col gap-4">

                    {{-- Ringkasan Kehadiran --}}
                    <div class="rounded-2xl p-5" style="background:var(--card-bg); border:1px solid var(--border);">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                                <h3 class="font-bold text-sm" style="color:var(--text-main);">Ringkasan</h3>
                            </div>
                            <a href="{{ route('laporan.index') }}"
                               class="text-[10px] font-bold uppercase tracking-widest hover:opacity-70"
                               style="color:var(--brand);">Detail →</a>
                        </div>
                        @php $sr = $totalGuests > 0 ? round(($totalSouvenirs / $totalGuests) * 100) : 0; @endphp
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span style="color:var(--text-muted);">Kehadiran Tamu</span>
                                    <span class="font-bold" style="color:var(--text-main);">{{ $totalCheckIns }} / {{ $totalGuests }}</span>
                                </div>
                                <div class="w-full rounded-full overflow-hidden" style="background:#f5f5f4; height:8px;">
                                    <div class="h-full rounded-full" style="width:{{ $attendRate }}%; background:#10b981;"></div>
                                </div>
                                <p class="text-[10px] mt-1" style="color:var(--text-hint);">{{ $attendRate }}% hadir dari total tamu</p>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span style="color:var(--text-muted);">Suvenir Diambil</span>
                                    <span class="font-bold" style="color:var(--text-main);">{{ $totalSouvenirs }} / {{ $totalGuests }}</span>
                                </div>
                                <div class="w-full rounded-full overflow-hidden" style="background:#f5f5f4; height:8px;">
                                    <div class="h-full rounded-full" style="width:{{ $sr }}%; background:#f59e0b;"></div>
                                </div>
                                <p class="text-[10px] mt-1" style="color:var(--text-hint);">{{ $sr }}% suvenir diambil</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tamu Terbaru --}}
                    <div class="rounded-2xl overflow-hidden"
                         style="background:var(--card-bg); border:1px solid var(--border);">
                        <div class="px-5 py-4 flex items-center justify-between"
                             style="border-bottom:1px solid var(--border);">
                            <div class="flex items-center gap-2">
                                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                                <h3 class="font-bold text-sm" style="color:var(--text-main);">Tamu Terbaru</h3>
                            </div>
                            <a href="{{ route('guests.index') }}"
                               class="text-[10px] font-bold uppercase tracking-widest hover:opacity-70"
                               style="color:var(--brand);">Lihat Semua →</a>
                        </div>
                        <div>
                            @forelse($recentGuests->take(5) as $guest)
                            <a href="{{ route('guests.edit', $guest) }}"
                               class="row-hover px-5 py-3.5 transition-colors flex items-center gap-3"
                               style="border-bottom:1px solid var(--border-subtle); display:flex;">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold"
                                     style="background:var(--brand-light); color:var(--brand);">
                                    {{ strtoupper(substr($guest->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm truncate" style="color:var(--text-main);">{{ $guest->name }}</p>
                                    <p class="text-xs" style="color:var(--text-hint);">{{ $guest->phone ?? '—' }}</p>
                                </div>
                                @if($guest->check_in_status)
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0"
                                          style="background:#d1fae5; color:#065f46;">Hadir</span>
                                @elseif($guest->souvenir_taken)
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0"
                                          style="background:#fef3c7; color:#92400e;">Suvenir</span>
                                @else
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0"
                                          style="background:#f5f5f4; color:#a8a29e;">Menunggu</span>
                                @endif
                            </a>
                            @empty
                            <div class="px-5 py-8 text-center">
                                <p class="text-xs" style="color:var(--text-hint);">Belum ada tamu terdaftar.</p>
                                <a href="{{ route('guests.create') }}"
                                   class="inline-block mt-2 text-xs font-bold hover:opacity-70"
                                   style="color:var(--brand);">+ Tambah Tamu</a>
                            </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

</body>
</html>