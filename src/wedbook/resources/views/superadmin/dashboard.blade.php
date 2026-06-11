@extends('layouts.main-layout')

@section('title', 'Dasbor Admin Utama')

@section('header')
<div>
    <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--brand);">
        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
    </p>
    <h1 class="text-lg font-bold" style="color:var(--text-main);">
        Dasbor Admin Utama
    </h1>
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
@endsection

@section('content')
<div class="space-y-6">
    {{-- ── 4 Kartu Statistik ──────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Total Pengelola --}}
        <a href="{{ route('superadmin.admins.index') }}"
           class="stat-card card p-5 block card-hover">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Total Pengelola</p>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:var(--brand-light);">
                    <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ $totalAdmins }}</p>
            <p class="text-xs mt-2" style="color:var(--text-hint);">akun pengelola →</p>
        </a>

        {{-- Total Petugas --}}
        <a href="{{ route('scanners.index') }}"
           class="stat-card card p-5 block card-hover"
           style="background:var(--brand); border-color:var(--brand);">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-white/70">Total Petugas</p>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-white/20">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                </div>
            </div>
            <p class="text-5xl font-bold leading-none text-white">{{ $totalScanners }}</p>
            <p class="text-xs mt-2 text-white/70">petugas pindai →</p>
        </a>

        {{-- Menunggu Persetujuan --}}
        <a href="{{ route('superadmin.pending-events') }}"
           class="stat-card card p-5 block card-hover"
           style="border-top:4px solid #f59e0b;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Menunggu Tinjauan</p>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:#fffbeb;">
                    <svg class="w-4 h-4" style="color:#f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ $pendingEvents }}</p>
            <p class="text-xs mt-2 font-bold" style="color:#f59e0b;">
                {{ $pendingEvents > 0 ? 'perlu ditinjau →' : 'semua sudah ditinjau' }}
            </p>
        </a>

        {{-- Acara Disetujui --}}
        <div class="stat-card card p-5"
             style="border-top:4px solid #10b981;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Acara Disetujui</p>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:#d1fae5;">
                    <svg class="w-4 h-4" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-5xl font-bold leading-none" style="color:var(--text-main);">{{ $approvedEvents }}</p>
            <p class="text-xs mt-2 font-bold" style="color:#10b981;">acara aktif</p>
        </div>

    </div>

    {{-- ── Konten Dua Kolom ────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Acara Menunggu Persetujuan --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between"
                 style="border-bottom:1px solid var(--border);">
                <div class="flex items-center gap-2">
                    <span class="w-1 h-4 rounded-full" style="background:#f59e0b;"></span>
                    <h3 class="font-bold text-sm" style="color:var(--text-main);">Menunggu Persetujuan</h3>
                </div>
                <a href="{{ route('superadmin.pending-events') }}"
                   class="text-[10px] font-bold uppercase tracking-widest hover:opacity-70"
                   style="color:var(--brand);">Lihat Semua →</a>
            </div>

            <div>
                @forelse($recentPendingEvents->take(5) as $event)
                <div class="px-6 py-4 flex items-start gap-3"
                     style="border-bottom:1px solid var(--border-subtle);">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                         style="background:#fef3c7;">
                        <svg class="w-4 h-4" style="color:#f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm truncate" style="color:var(--text-main);">{{ $event->title }}</p>
                        <p class="text-xs mt-0.5" style="color:var(--text-hint);">
                            oleh {{ $event->user->name }} •
                            {{ $event->event_date->translatedFormat('d M Y') }}
                        </p>
                    </div>
                    <div class="flex gap-1.5 flex-shrink-0">
                        {{-- Setujui --}}
                        <form action="{{ route('superadmin.approve-event', $event) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-[11px] font-bold text-white transition-opacity hover:opacity-80"
                                    style="background:#10b981;">
                                Setujui
                            </button>
                        </form>
                        {{-- Tolak --}}
                        <form action="{{ route('superadmin.reject-event', $event) }}" method="POST" class="inline"
                              onsubmit="return confirm('Tolak acara \'{{ addslashes($event->title) }}\'?')">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-[11px] font-bold text-white transition-opacity hover:opacity-80"
                                    style="background:#ef4444;">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3"
                         style="background:#d1fae5;">
                        <svg class="w-6 h-6" style="color:#10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold" style="color:var(--text-main);">Semua acara sudah ditinjau</p>
                    <p class="text-xs mt-1" style="color:var(--text-hint);">Tidak ada acara yang menunggu persetujuan.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Pengelola Terbaru --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between"
                 style="border-bottom:1px solid var(--border);">
                <div class="flex items-center gap-2">
                    <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                    <h3 class="font-bold text-sm" style="color:var(--text-main);">Pengelola Terbaru</h3>
                </div>
                <a href="{{ route('superadmin.admins.create') }}"
                   class="btn-brand px-3 py-1.5 text-[11px] font-bold text-white">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Pengelola
                </a>
            </div>

            <div>
                @forelse($recentAdmins as $admin)
                <div class="row-hover px-6 py-4 flex items-center gap-3 transition-colors"
                     style="border-bottom:1px solid var(--border-subtle);"
                     onclick="window.location='{{ route('superadmin.admins.show', $admin) }}'">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold text-white"
                         style="background:var(--brand);">
                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm truncate" style="color:var(--text-main);">{{ $admin->name }}</p>
                        <p class="text-xs mt-0.5 font-mono truncate" style="color:var(--text-hint);">{{ $admin->email }}</p>
                    </div>
                    <div class="flex gap-1.5 flex-shrink-0">
                        <a href="{{ route('superadmin.admins.show', $admin) }}"
                           class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                           style="border:1px solid var(--border); background:#fff; color:var(--text-muted);"
                           onclick="event.stopPropagation();">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>
                        <a href="{{ route('superadmin.admins.edit', $admin) }}"
                           class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                           style="border:1px solid var(--border); background:#fff; color:var(--text-muted);"
                           onclick="event.stopPropagation();">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center">
                    <p class="text-sm" style="color:var(--text-hint);">Belum ada akun pengelola.</p>
                    <a href="{{ route('superadmin.admins.create') }}"
                       class="inline-block mt-2 text-sm font-bold hover:opacity-70"
                       style="color:var(--brand);">Buat pengelola pertama →</a>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection