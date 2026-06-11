<!-- Reusable Sidebar Component -->
<aside class="w-64 bg-[#f8f6f4] h-full flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 flex-shrink-0">

    {{-- Logo --}}
    <div class="p-6 pb-4">
        <a href="{{ route('landing') }}" class="block">
            <img src="{{ asset('img/logo.png') }}"
                 alt="Evently"
                 class="h-10 w-auto object-contain">
        </a>
        <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest mt-2">
            {{ Auth::user()->role === 'super_admin' ? 'Admin Utama' : ($subtitle ?? 'Pengelola Acara') }}
        </p>
    </div>

    {{-- Navigasi --}}
    <nav class="flex-1 px-4 pt-4 space-y-1 overflow-y-auto">

        @if(Auth::user()->role === 'super_admin')
            {{-- Super Admin --}}
            <a href="{{ route('superadmin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                      {{ request()->routeIs('superadmin.dashboard') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Dasbor
            </a>

            @php
                $pendingEventsCount = \App\Models\Event::where('status', 'draft')->count();
            @endphp
            <a href="{{ route('superadmin.pending-events') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                      {{ request()->routeIs('superadmin.pending-events') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Persetujuan Acara
                @if($pendingEventsCount > 0)
                <span class="ml-auto text-[10px] font-bold px-2 py-0.5 rounded-full text-white"
                      style="background:#8b5a2b;">{{ $pendingEventsCount }}</span>
                @endif
            </a>

            <a href="{{ route('superadmin.admins.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                      {{ request()->routeIs('superadmin.admins.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Kelola Pengelola
            </a>

            <a href="{{ route('laporan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                      {{ request()->routeIs('laporan.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Laporan
            </a>
        @else
            {{-- Admin / Scanner / Other --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                      {{ request()->routeIs('dashboard') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Dasbor
            </a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('events.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                          {{ request()->routeIs('events.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Acara
                </a>

                <a href="{{ route('guests.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                          {{ request()->routeIs('guests.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Daftar Tamu
                </a>

                <a href="{{ route('invitation-templates.home') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                          {{ request()->routeIs('invitation-templates.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Templat Undangan
                </a>

                <a href="{{ route('scanners.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                          {{ request()->routeIs('scanners.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2a2 2 0 002-2v-6a2 2 0 00-2-2h-2m0 10V4a2 2 0 00-2-2h-8a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2z"/>
                    </svg>
                    Kelola Petugas
                </a>
            @endif

            {{-- Scanner menu --}}
            @if(Auth::user()->role === 'scanner')
                <a href="{{ route('scanner.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                          {{ request()->routeIs('scanner.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8H3a2 2 0 00-2 2v10a2 2 0 002 2h2M5 8V6a2 2 0 012-2h10a2 2 0 012 2v2M5 8h14"/>
                    </svg>
                    Pindai QR
                </a>
            @endif

            <a href="{{ route('laporan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors
                      {{ request()->routeIs('laporan.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : 'text-stone-600 hover:bg-stone-200/50' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Laporan
            </a>
        @endif
    </nav>

    {{-- Footer sidebar --}}
    <div class="p-4 border-t border-stone-200 space-y-1">

        {{-- Info user --}}
        <div class="flex items-center gap-3 px-4 py-3 mb-1">
            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold text-white"
                 style="background:#8b5a2b;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-stone-900 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-stone-400 uppercase tracking-widest font-bold">
                    @php
                        $roleLabel = [
                            'admin'       => 'Pengelola',
                            'super_admin' => 'Admin Utama',
                            'scanner'     => 'Petugas Check-in',
                        ];
                        echo $roleLabel[Auth::user()->role ?? ''] ?? 'Pengguna';
                    @endphp
                </p>
            </div>
        </div>

        @if(Auth::user()->role !== 'super_admin')
        <a href="{{ route('help.index') }}"
           class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors text-sm {{ request()->routeIs('help.*') ? 'bg-white shadow-sm text-[#8b5a2b] font-bold' : '' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Pusat Bantuan
        </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 bg-[#8b5a2b] hover:bg-[#6a4f3d] text-white rounded-xl transition-colors font-bold text-sm">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar
            </button>
        </form>

    </div>
</aside>
