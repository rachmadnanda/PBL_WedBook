<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Acara — Evently</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:#8B5A2B; --brand-hover:#7A4F25; --brand-light:#F5EDE0; --brand-border:#D6C4A8;
            --page-bg:#FAF9F7; --card-bg:#FFFFFF; --border:#E7E5E4; --border-subtle:#F5F5F4;
            --text-main:#1C1917; --text-muted:#78716C; --text-hint:#A8A29E;
        }
        * { font-family:'Manrope',sans-serif; }
        body { background:var(--page-bg); color:var(--text-main); }
        ::-webkit-scrollbar{width:4px} ::-webkit-scrollbar-track{background:transparent} ::-webkit-scrollbar-thumb{background:var(--border);border-radius:99px}
        .row-hover:hover{background:var(--brand-light);cursor:pointer}
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-64 h-full flex flex-col z-20 flex-shrink-0" style="background:#FAF9F7; border-right:1px solid var(--border);">
        <div class="px-6 py-7 flex-shrink-0">
            <p style="font-family:'Playfair Display',serif; font-size:1.5rem; color:var(--brand);">Evently</p>
            <p class="text-[10px] font-bold uppercase tracking-widest mt-0.5" style="color:var(--text-hint);">Admin Utama</p>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a href="{{ route('superadmin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-200/50">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                Dasbor
            </a>
            <a href="{{ route('superadmin.pending-events') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-white shadow-sm"
               style="color:var(--brand);">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                Persetujuan Acara
                @if($pendingEvents->count() > 0)
                <span class="ml-auto text-[10px] font-bold px-2 py-0.5 rounded-full text-white"
                      style="background:var(--brand);">{{ $pendingEvents->count() }}</span>
                @endif
            </a>
            <a href="{{ route('superadmin.admins.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-200/50">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                Kelola Pengelola
            </a>
            <a href="{{ route('laporan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-200/50">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                Laporan
            </a>
        </nav>
        <div class="p-4" style="border-top:1px solid var(--border);">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90" style="background:var(--brand);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten --}}
    <main class="flex-1 flex flex-col h-full overflow-hidden" style="background:var(--page-bg);">

        <header class="h-16 px-8 flex items-center justify-between flex-shrink-0 bg-white" style="border-bottom:1px solid var(--border);">
            <div>
                <h2 class="text-xl font-bold" style="color:var(--text-main);">Persetujuan Acara</h2>
                <p class="text-xs mt-0.5" style="color:var(--text-hint);">Tinjau dan setujui atau tolak acara yang diajukan pengelola</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-bold" style="color:var(--text-main);">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Admin Utama</p>
                </div>
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
                     style="background:var(--brand);">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">

            @if($pendingEvents->count() > 0)
            <div class="space-y-4">
                @foreach($pendingEvents as $event)
                <div class="rounded-2xl overflow-hidden" style="background:var(--card-bg); border:1px solid var(--border);">
                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-0">

                        {{-- Gambar --}}
                        @if($event->cover_image)
                        <div class="lg:col-span-1">
                            <img src="{{ asset('storage/' . $event->cover_image) }}"
                                 alt="{{ $event->title }}"
                                 class="w-full h-full object-cover min-h-[160px] max-h-[200px]">
                        </div>
                        @endif

                        {{-- Detail --}}
                        <div class="{{ $event->cover_image ? 'lg:col-span-2' : 'lg:col-span-3' }} p-6">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="flex-1">
                                    <h3 class="font-bold text-base" style="color:var(--text-main);">{{ $event->title }}</h3>
                                    <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full"
                                          style="background:var(--warning-bg); color:var(--warning-text);">Menunggu Tinjauan</span>
                                </div>
                            </div>
                            <div class="space-y-1.5 text-sm" style="color:var(--text-muted);">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                    </svg>
                                    <span>{{ $event->user->name }} &bull; {{ $event->user->email }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                    <span>{{ $event->event_date->translatedFormat('l, d F Y') }} pukul {{ $event->event_time->format('H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                    <span>{{ $event->venue_name }}, {{ $event->venue_address }}</span>
                                </div>
                                @if($event->google_maps_link)
                                <a href="{{ $event->google_maps_link }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-xs font-bold hover:opacity-70"
                                   style="color:var(--brand);">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                    Lihat di Google Maps
                                </a>
                                @endif
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="lg:col-span-1 p-6 flex flex-col justify-center gap-3" style="border-left:1px solid var(--border);">
                            <form action="{{ route('superadmin.approve-event', $event) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl font-bold text-sm text-white transition-opacity hover:opacity-90"
                                        style="background:#10b981;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Setujui
                                </button>
                            </form>
                            <form action="{{ route('superadmin.reject-event', $event) }}" method="POST"
                                  onsubmit="return confirm('Tolak acara \'{{ addslashes($event->title) }}\'?')">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl font-bold text-sm text-white transition-opacity hover:opacity-90"
                                        style="background:#ef4444;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tolak
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($pendingEvents->hasPages())
            <div class="mt-5 flex justify-end">
                {{ $pendingEvents->links() }}
            </div>
            @endif

            @else
            <div class="flex flex-col items-center justify-center py-20">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mb-4"
                     style="background:#d1fae5;">
                    <svg class="w-8 h-8" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="font-bold text-base mb-1" style="color:var(--text-main);">Semua acara sudah ditinjau</p>
                <p class="text-sm" style="color:var(--text-hint);">Tidak ada acara yang menunggu persetujuan saat ini.</p>
                <a href="{{ route('superadmin.dashboard') }}" class="mt-4 text-sm font-bold hover:opacity-70" style="color:var(--brand);">
                    ← Kembali ke Dasbor
                </a>
            </div>
            @endif

        </div>
    </main>

</body>
</html>