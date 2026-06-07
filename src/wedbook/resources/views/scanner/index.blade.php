<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pindai QR — {{ $event->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:        #8B5A2B;
            --brand-hover:  #7A4F25;
            --brand-light:  #F5EDE0;
            --page-bg:      #FAF9F7;
            --card-bg:      #FFFFFF;
            --border:       #E7E5E4;
            --border-subtle:#F5F5F4;
            --text-main:    #1C1917;
            --text-muted:   #78716C;
            --text-hint:    #A8A29E;
        }
        * { font-family: 'Manrope', sans-serif; }
        body { background: var(--page-bg); color: var(--text-main); }
        .serif { font-family: 'Playfair Display', serif; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }

        /* Animasi hasil scan */
        .result-box { transition: all .25s ease; }
        #camera-reader video { border-radius: 12px; }
        #camera-reader { min-height: 240px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    {{-- ── Sidebar Petugas ──────────────────────────────── --}}
    <aside class="w-64 h-full flex flex-col z-20 flex-shrink-0"
           style="background:#FAF9F7; border-right:1px solid var(--border);">

        <div class="px-6 py-7 flex-shrink-0">
            <p class="serif text-2xl font-normal" style="color:var(--brand);">Evently</p>
            <p class="text-[10px] font-bold uppercase tracking-widest mt-0.5" style="color:var(--text-hint);">
                Petugas Pindai
            </p>
        </div>

        <nav class="flex-1 px-4 space-y-1">
            <a href="{{ route('scanner.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-white shadow-sm transition-colors"
               style="color:var(--brand);">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z"/>
                </svg>
                Pindai QR
            </a>
        </nav>

        {{-- Info acara --}}
        <div class="mx-4 mb-4 p-4 rounded-xl" style="background:var(--brand-light); border:1px solid var(--brand-border);">
            <p class="text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:var(--brand);">Acara Aktif</p>
            <p class="font-bold text-sm leading-snug" style="color:var(--text-main);">{{ $event->title }}</p>
            <p class="text-xs mt-1" style="color:var(--text-muted);">
                {{ $event->event_date->translatedFormat('d M Y') }}
            </p>
        </div>

        <div class="p-4" style="border-top:1px solid var(--border);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90 transition-all"
                        style="background:var(--brand);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Konten Utama ─────────────────────────────────── --}}
    <main class="flex-1 flex flex-col h-full overflow-hidden" style="background:var(--page-bg);">

        {{-- Tajuk --}}
        <header class="h-16 px-8 flex items-center justify-between flex-shrink-0 bg-white"
                style="border-bottom:1px solid var(--border);">
            <div>
                <h2 class="text-xl font-bold" style="color:var(--text-main);">Pindai Kode QR</h2>
                <p class="text-xs mt-0.5" style="color:var(--text-hint);">
                    Lapor masuk tamu secara langsung
                </p>
            </div>
            {{-- Statistik ringkas di tajuk --}}
            <div class="flex items-center gap-4">
                <div class="text-center">
                    <p class="text-lg font-bold leading-none" style="color:var(--text-main);">{{ $checkedIn }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider mt-0.5" style="color:#10b981;">Hadir</p>
                </div>
                <div class="w-px h-8" style="background:var(--border);"></div>
                <div class="text-center">
                    <p class="text-lg font-bold leading-none" style="color:var(--text-main);">{{ $totalGuests }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider mt-0.5" style="color:var(--text-hint);">Total</p>
                </div>
                <div class="w-px h-8" style="background:var(--border);"></div>
                <div class="text-center">
                    <p class="text-lg font-bold leading-none" style="color:var(--text-main);">{{ $pending }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider mt-0.5" style="color:#f59e0b;">Menunggu</p>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-5xl mx-auto">

                {{-- ── Progress bar kehadiran ──────────────── --}}
                @php $rate = $totalGuests > 0 ? round(($checkedIn / $totalGuests) * 100) : 0; @endphp
                <div class="rounded-2xl p-5 mb-5"
                     style="background:var(--card-bg); border:1px solid var(--border);">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-bold" style="color:var(--text-main);">
                            Progress Kehadiran
                        </span>
                        <span class="text-sm font-bold" style="color:#10b981;">
                            {{ $checkedIn }} / {{ $totalGuests }} tamu ({{ $rate }}%)
                        </span>
                    </div>
                    <div class="w-full rounded-full overflow-hidden" style="background:var(--border); height:10px;">
                        <div class="h-full rounded-full transition-all duration-500"
                             style="width:{{ $rate }}%; background:#10b981;"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                    {{-- ── Panel Pindai Utama ──────────────── --}}
                    <div class="lg:col-span-2 rounded-2xl p-6"
                         style="background:var(--card-bg); border:1px solid var(--border);">

                        <div class="flex items-center gap-2 mb-5">
                            <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                            <h3 class="font-bold text-sm" style="color:var(--text-main);">Input Kode QR</h3>
                        </div>

                        {{-- Input QR --}}
                        <div class="mb-4">
                            <input type="text" id="qrInput"
                                   class="w-full px-4 py-3.5 rounded-xl text-base font-mono transition-all"
                                   style="border:2px solid var(--border); background:#FAFAF9; color:var(--text-main); outline:none;"
                                   placeholder="Pindai atau ketik kode QR..."
                                   autofocus
                                   onfocus="this.style.borderColor='var(--brand)'; this.style.boxShadow='0 0 0 3px rgba(139,90,43,.1)'"
                                   onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'">
                        </div>

                        {{-- Hasil scan --}}
                        <div id="result" class="hidden result-box rounded-xl p-4 mb-4 text-center font-bold text-sm"></div>

                        {{-- Tombol aksi --}}
                        <div class="grid grid-cols-3 gap-3 mb-5">
                            <button id="checkInBtn"
                                    class="py-3 rounded-xl font-bold text-sm text-white flex items-center justify-center gap-2 transition-opacity hover:opacity-90"
                                    style="background:#10b981;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Lapor Masuk
                            </button>
                            <button id="clearBtn"
                                    class="py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-colors hover:opacity-80"
                                    style="background:var(--border-subtle); color:var(--text-muted);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Hapus
                            </button>
                            <button id="focusBtn"
                                    class="py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-colors hover:opacity-80"
                                    style="background:var(--brand-light); color:var(--brand); border:1px solid var(--brand-border);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"/>
                                </svg>
                                Fokus
                            </button>
                        </div>

                        {{-- Kamera --}}
                        <div class="rounded-xl p-4" style="background:var(--brand-light); border:1px solid var(--brand-border);">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <button id="startCameraBtn" type="button"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white transition-opacity hover:opacity-90"
                                        style="background:var(--brand);">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                                    </svg>
                                    Aktifkan Kamera
                                </button>
                                <button id="stopCameraBtn" type="button" disabled
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold transition-opacity opacity-40"
                                        style="border:1px solid var(--brand-border); color:var(--brand); background:#fff;">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 017.5 5.25h9a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25h-9a2.25 2.25 0 01-2.25-2.25v-9z"/>
                                    </svg>
                                    Hentikan
                                </button>
                                <span id="cameraStatus" class="text-xs font-medium" style="color:var(--brand);">
                                    Kamera belum aktif
                                </span>
                            </div>
                            <div class="mb-3">
                                <select id="cameraSelect"
                                        class="w-full px-3 py-2 rounded-lg text-sm"
                                        style="border:1px solid var(--brand-border); background:#fff; color:var(--text-main); outline:none;">
                                    <option value="">Memuat daftar kamera...</option>
                                </select>
                            </div>
                            <div id="camera-reader" class="hidden w-full rounded-xl overflow-hidden"
                                 style="border:1px solid var(--brand-border);"></div>
                        </div>

                    </div>

                    {{-- ── Panel Kanan: Info + Riwayat ─────── --}}
                    <div class="flex flex-col gap-4">

                        {{-- Panduan --}}
                        <div class="rounded-2xl p-5"
                             style="background:var(--card-bg); border:1px solid var(--border);">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                                <h3 class="font-bold text-sm" style="color:var(--text-main);">Panduan</h3>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-start gap-2.5 p-3 rounded-xl" style="background:#d1fae5;">
                                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#065f46;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold" style="color:#065f46;">Lapor Masuk</p>
                                        <p class="text-xs mt-0.5" style="color:#065f46;">Pindai QR tamu untuk mencatat kehadiran</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5 p-3 rounded-xl" style="background:var(--brand-light);">
                                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold" style="color:var(--brand);">Input Manual</p>
                                        <p class="text-xs mt-0.5" style="color:var(--brand);">Ketik kode QR jika kamera tidak tersedia</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5 p-3 rounded-xl" style="background:#fee2e2;">
                                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#991b1b;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-bold" style="color:#991b1b;">Perlindungan Ganda</p>
                                        <p class="text-xs mt-0.5" style="color:#991b1b;">Sistem mencegah lapor masuk ganda otomatis</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Detail acara --}}
                        <div class="rounded-2xl p-5"
                             style="background:var(--card-bg); border:1px solid var(--border);">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                                <h3 class="font-bold text-sm" style="color:var(--text-main);">Detail Acara</h3>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-sm">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                    <span style="color:var(--text-muted);">{{ $event->event_date->translatedFormat('d M Y') }}</span>
                                </div>
                                @if($event->event_time)
                                <div class="flex items-center gap-2 text-sm">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span style="color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB</span>
                                </div>
                                @endif
                                <div class="flex items-start gap-2 text-sm">
                                    <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                    <span style="color:var(--text-muted);">{{ $event->venue_name }}</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ── Riwayat Pindai Terbaru ──────────────── --}}
                @if($recentScans->count() > 0)
                <div class="mt-5 rounded-2xl overflow-hidden"
                     style="background:var(--card-bg); border:1px solid var(--border);">
                    <div class="px-6 py-4" style="border-bottom:1px solid var(--border);">
                        <div class="flex items-center gap-2">
                            <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                            <h3 class="font-bold text-sm" style="color:var(--text-main);">Riwayat Pindai Terbaru</h3>
                        </div>
                    </div>
                    <table class="w-full border-collapse">
                        <thead>
                            <tr style="background:#FAFAF9; border-bottom:1px solid var(--border);">
                                <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Waktu</th>
                                <th class="px-6 py-3 text-left text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Nama Tamu</th>
                                <th class="px-6 py-3 text-center text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentScans as $scan)
                            <tr style="border-bottom:1px solid var(--border-subtle);">
                                <td class="px-6 py-3 text-sm" style="color:var(--text-muted);">
                                    <span title="{{ $scan->scanned_at->format('d M Y H:i:s') }}">
                                        {{ $scan->scanned_at->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm font-semibold" style="color:var(--text-main);">
                                    {{ $scan->guest->name }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold text-white"
                                          style="background:#10b981;">
                                        Hadir ✓
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

            </div>
        </div>
    </main>

    <script src="https://unpkg.com/html5-qrcode" defer></script>
    <script>
        const qrInput       = document.getElementById('qrInput');
        const checkInBtn    = document.getElementById('checkInBtn');
        const clearBtn      = document.getElementById('clearBtn');
        const focusBtn      = document.getElementById('focusBtn');
        const resultDiv     = document.getElementById('result');
        const startCameraBtn= document.getElementById('startCameraBtn');
        const stopCameraBtn = document.getElementById('stopCameraBtn');
        const cameraSelect  = document.getElementById('cameraSelect');
        const cameraReader  = document.getElementById('camera-reader');
        const cameraStatus  = document.getElementById('cameraStatus');

        let html5QrCode     = null;
        let cameraActive    = false;
        let isProcessing    = false;
        let availableCameras= [];

        // ── Pilih kamera default ──────────────────────────
        function chooseDefaultCamera(cameras) {
            const saved = localStorage.getItem('scanner-camera-id');
            if (saved) {
                const found = cameras.find(c => c.id === saved);
                if (found) return found;
            }
            const preferred = [/usb/i, /integrated/i, /webcam/i, /camera/i, /hd/i];
            const blocked   = [/droidcam/i, /obs/i, /virtual/i, /snap/i, /nvidia/i];
            const filtered  = cameras.filter(c => !blocked.some(p => p.test(c.label || '')));
            for (const p of preferred) {
                const m = filtered.find(c => p.test(c.label || ''));
                if (m) return m;
            }
            return filtered[0] || cameras[0];
        }

        function renderCameraOptions(cameras) {
            cameraSelect.innerHTML = '';
            cameras.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.label || `Kamera ${c.id}`;
                cameraSelect.appendChild(opt);
            });
            const def = chooseDefaultCamera(cameras);
            if (def) cameraSelect.value = def.id;
        }

        // ── Kirim permintaan check-in ─────────────────────
        async function scanQR() {
            const code = qrInput.value.trim();
            if (!code) { showResult('Masukkan atau pindai kode QR terlebih dahulu.', 'error'); return; }
            try {
                const res  = await fetch('/scanner/checkin', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ qr_code: code })
                });
                const data = await res.json();
                if (res.ok) {
                    showResult(`✓ ${data.message}`, 'success');
                    qrInput.value = '';
                    playBeep('success');
                } else {
                    showResult(`✗ ${data.error || 'Kode QR tidak valid'}`, 'error');
                    playBeep('error');
                }
            } catch {
                showResult('✗ Gagal terhubung ke server.', 'error');
            }
        }

        // ── Tampilkan hasil ───────────────────────────────
        function showResult(msg, type) {
            const ok = type === 'success';
            resultDiv.style.cssText = ok
                ? 'background:#d1fae5; color:#065f46; border:1px solid #6ee7b7;'
                : 'background:#fee2e2; color:#991b1b; border:1px solid #fca5a5;';
            resultDiv.textContent = msg;
            resultDiv.classList.remove('hidden');
            setTimeout(() => resultDiv.classList.add('hidden'), 3500);
        }

        // ── Bunyi notifikasi ──────────────────────────────
        function playBeep(type) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain= ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.value = type === 'success' ? 880 : 300;
                gain.gain.setValueAtTime(.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(.001, ctx.currentTime + .3);
                osc.start();
                osc.stop(ctx.currentTime + .3);
            } catch {}
        }

        // ── Kamera ───────────────────────────────────────
        function setCameraStatus(msg, err = false) {
            cameraStatus.textContent = msg;
            cameraStatus.style.color = err ? '#ef4444' : 'var(--brand)';
        }

        async function startCamera() {
            if (cameraActive || !window.Html5Qrcode) return;
            try {
                const cams = await Html5Qrcode.getCameras();
                availableCameras = cams || [];
                if (!availableCameras.length) { setCameraStatus('Kamera tidak ditemukan.', true); return; }
                renderCameraOptions(availableCameras);

                const camId = cameraSelect.value || chooseDefaultCamera(availableCameras)?.id;
                cameraReader.classList.remove('hidden');
                html5QrCode = new Html5Qrcode('camera-reader');
                await html5QrCode.start(
                    { deviceId: { exact: camId } },
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    async (decoded) => {
                        if (isProcessing) return;
                        isProcessing = true;
                        qrInput.value = decoded;
                        await scanQR();
                        setTimeout(() => isProcessing = false, 1200);
                    },
                    () => {}
                );
                cameraActive = true;
                localStorage.setItem('scanner-camera-id', camId);
                startCameraBtn.disabled = true;
                startCameraBtn.classList.add('opacity-50', 'cursor-not-allowed');
                stopCameraBtn.disabled = false;
                stopCameraBtn.classList.remove('opacity-40');
                const label = availableCameras.find(c => c.id === camId)?.label || 'kamera aktif';
                setCameraStatus(`Aktif: ${label}`);
            } catch (e) {
                cameraReader.classList.add('hidden');
                setCameraStatus('Izinkan akses kamera di browser.', true);
                console.error(e);
            }
        }

        async function stopCamera() {
            if (!html5QrCode || !cameraActive) return;
            try { await html5QrCode.stop(); await html5QrCode.clear(); } catch {}
            html5QrCode = null; cameraActive = false;
            cameraReader.classList.add('hidden');
            startCameraBtn.disabled = false;
            startCameraBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            stopCameraBtn.disabled = true;
            stopCameraBtn.classList.add('opacity-40');
            setCameraStatus('Kamera dihentikan.');
        }

        // ── Event listeners ───────────────────────────────
        checkInBtn.onclick   = () => scanQR();
        clearBtn.onclick     = () => { qrInput.value = ''; resultDiv.classList.add('hidden'); qrInput.focus(); };
        focusBtn.onclick     = () => qrInput.focus();
        qrInput.onkeypress   = e => { if (e.key === 'Enter') { e.preventDefault(); scanQR(); } };
        startCameraBtn.onclick = () => startCamera();
        stopCameraBtn.onclick  = () => stopCamera();
        cameraSelect.onchange  = () => { if (cameraSelect.value) localStorage.setItem('scanner-camera-id', cameraSelect.value); };

        window.addEventListener('DOMContentLoaded', () => {
            qrInput.focus();
            if (window.Html5Qrcode) {
                Html5Qrcode.getCameras()
                    .then(cams => {
                        availableCameras = cams || [];
                        if (availableCameras.length) renderCameraOptions(availableCameras);
                        else cameraSelect.innerHTML = '<option value="">Kamera tidak ditemukan</option>';
                    })
                    .catch(() => { cameraSelect.innerHTML = '<option value="">Gagal memuat kamera</option>'; });
            }
        });

        window.addEventListener('beforeunload', () => { if (cameraActive) stopCamera(); });
    </script>

</body>
</html>