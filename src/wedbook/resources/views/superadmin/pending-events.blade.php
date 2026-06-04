<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Acara - Evently SuperAdmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background-color: #ffffff; }
        .serif-font { font-family: 'Merriweather', serif; font-weight: 700; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-stone-900">

    <aside class="w-64 bg-[#f8f6f4] h-full flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 flex-shrink-0">
        <div class="p-8 pb-4">
            <h1 class="serif-font text-2xl text-[#8b7355] mb-1">Evently</h1>
            <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">SuperAdmin</p>
        </div>

        <nav class="flex-1 px-4 pt-6 space-y-1">
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dasbor
            </a>
            <a href="{{ route('superadmin.pending-events') }}" class="flex items-center gap-3 px-4 py-3 bg-white rounded-xl shadow-sm text-[#7a5d47] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Persetujuan Acara
            </a>
            <a href="{{ route('superadmin.admins.index') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Kelola Admin
            </a>
        </nav>

        <div class="p-4 border-t border-stone-200 space-y-2">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">
        
        <header class="h-20 px-10 flex items-center justify-end flex-shrink-0">
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-stone-900">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest">SuperAdmin</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1c1917&color=fff" alt="Profil" class="w-10 h-10 rounded-full border border-stone-200">
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 pt-4">
            
            <div class="mb-8">
                <h2 class="text-4xl text-stone-900 mb-2 font-bold">Acara Menunggu Persetujuan</h2>
                <p class="text-stone-500">Tinjau dan setujui atau tolak acara yang diajukan oleh admin</p>
            </div>

            @if($pendingEvents->count() > 0)
                <div class="space-y-4">
                    @foreach($pendingEvents as $event)
                        <div class="bg-white border border-stone-200 rounded-2xl p-6 hover:shadow-lg transition-shadow">
                            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                                <!-- Event Image -->
                                @if($event->cover_image)
                                    <div class="lg:col-span-1">
                                        <img src="{{ asset('storage/' . $event->cover_image) }}" alt="{{ $event->title }}" class="w-full h-40 object-cover rounded-lg">
                                    </div>
                                @endif
                                <!-- Event Details -->
                                <div class="lg:col-span-2">
                                    <h3 class="text-xl text-stone-900 mb-2 font-bold">{{ $event->title }}</h3>
                                    <div class="space-y-1 text-sm text-stone-600">
                                        <p><span class="font-bold">Admin:</span> {{ $event->user->name }} ({{ $event->user->email }})</p>
                                        <p><span class="font-bold">Tanggal:</span> {{ $event->event_date->format('d M Y') }} pukul {{ $event->event_time->format('H:i') }}</p>
                                        <p><span class="font-bold">Tempat:</span> {{ $event->venue_name }}</p>
                                        <p><span class="font-bold">Status:</span> <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">{{ $event->status == 'published' ? 'Diterbitkan' : ($event->status == 'draft' ? 'Draf' : 'Diarsipkan') }}</span></p>
                                    </div>
                                </div>
                                <!-- Actions -->
                                <div class="lg:col-span-1 flex flex-col gap-2 justify-center">
                                    <form action="{{ route('superadmin.approve-event', $event) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-2 bg-green-500 text-white font-bold rounded-lg hover:bg-green-600 transition-colors">
                                            ✓ Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.reject-event', $event) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600 transition-colors" onclick="return confirm('Apakah Anda yakin ingin menolak acara ini?')">
                                            ✕ Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $pendingEvents->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-stone-50 rounded-2xl">
                    <svg class="w-20 h-20 mx-auto text-stone-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-stone-500 text-lg">Tidak ada acara menunggu untuk ditinjau</p>
                    <p class="text-stone-400 text-sm mt-2">Semua acara yang diajukan telah diproses</p>
                </div>
            @endif
        </div>
    </main>

</body>
</html>
