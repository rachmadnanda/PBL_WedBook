<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor SuperAdmin - Evently</title>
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
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-white rounded-xl shadow-sm text-[#7a5d47] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dasbor
            </a>
            <a href="{{ route('superadmin.pending-events') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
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
            
            <div class="mb-10">
                <h2 class="text-5xl font-bold text-stone-900 mb-2">Selamat datang kembali, SuperAdmin.</h2>
                <p class="text-stone-500 text-base">Kelola admin, setujui acara, dan pantau seluruh platform.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                
                <div class="bg-[#fceded] rounded-2xl p-6 flex flex-col justify-between h-40">
                    <p class="text-[10px] font-bold text-stone-600 uppercase tracking-widest">Total Akun Admin</p>
                    <div class="flex items-end gap-3">
                        <span class="text-6xl font-bold text-[#7a5d47]">{{ $totalAdmins }}</span>
                    </div>
                </div>

                <div class="bg-[#7a5d47] rounded-2xl p-6 flex flex-col justify-between h-40 shadow-lg shadow-[#7a5d47]/20">
                    <p class="text-[10px] font-bold text-white/80 uppercase tracking-widest">Total Scanner</p>
                    <span class="text-6xl font-bold text-white">{{ $totalScanners }}</span>
                </div>

                <div class="bg-[#fbbf24]/20 rounded-2xl p-6 flex flex-col justify-between h-40">
                    <p class="text-[10px] font-bold text-amber-900 uppercase tracking-widest">Acara Menunggu</p>
                    <span class="text-6xl font-bold text-amber-900">{{ $pendingEvents }}</span>
                </div>

                <div class="bg-[#86efac]/30 rounded-2xl p-6 flex flex-col justify-between h-40">
                    <p class="text-[10px] font-bold text-green-900 uppercase tracking-widest">Acara Disetujui</p>
                    <span class="text-6xl font-bold text-green-900">{{ $approvedEvents }}</span>
                </div>
            </div>

            <!-- Pending Events Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-stone-900">Acara Menunggu Persetujuan Terbaru</h3>
                    <a href="{{ route('superadmin.pending-events') }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold">Lihat Semua →</a>
                </div>

                @if($recentPendingEvents->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentPendingEvents->take(5) as $event)
                            <div class="bg-white border border-stone-200 rounded-xl p-4 hover:shadow-md transition-shadow group">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-bold text-stone-900 mb-1">{{ $event->title }}</h4>
                                        <p class="text-sm text-stone-500">oleh {{ $event->user->name }} • {{ $event->event_date->format('d M Y') }}</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <form action="{{ route('superadmin.approve-event', $event) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-lg hover:bg-green-600 transition-colors">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('superadmin.reject-event', $event) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-lg hover:bg-red-600 transition-colors" onclick="return confirm('Apakah Anda yakin ingin menolak acara ini?')">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 bg-stone-50 rounded-xl">
                        <p class="text-stone-500">Tidak ada acara menunggu untuk ditinjau</p>
                    </div>
                @endif
            </div>

            <!-- Recent Admins Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-stone-900">Akun Admin Terbaru</h3>
                    <a href="{{ route('superadmin.admins.create') }}" class="bg-[#7a5d47] text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-[#6a4f3d] transition-colors">+ Buat Admin</a>
                </div>

                @if($recentAdmins->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentAdmins as $admin)
                            <div class="bg-white border border-stone-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 flex-1">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=8b5a2b&color=fff" alt="{{ $admin->name }}" class="w-10 h-10 rounded-full">
                                        <div>
                                            <h4 class="font-bold text-stone-900">{{ $admin->name }}</h4>
                                            <p class="text-xs text-stone-500">{{ $admin->email }}</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('superadmin.admins.show', $admin) }}" class="px-3 py-1 text-[#7a5d47] border border-[#7a5d47] rounded-lg text-xs font-bold hover:bg-[#7a5d47] hover:text-white transition-colors">Lihat</a>
                                        <a href="{{ route('superadmin.admins.edit', $admin) }}" class="px-3 py-1 text-blue-600 border border-blue-600 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition-colors">Ubah</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 bg-stone-50 rounded-xl">
                        <p class="text-stone-500">Belum ada akun admin</p>
                        <a href="{{ route('superadmin.admins.create') }}" class="text-[#7a5d47] font-bold hover:underline mt-2 inline-block">Buat admin pertama →</a>
                    </div>
                @endif
            </div>
        </div>
    </main>

</body>
</html>
