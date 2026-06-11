@extends('layouts.main-layout')

@section('title', 'Persetujuan Acara')

@section('header')
<div>
    <h1 class="text-lg font-bold" style="color:var(--text-main);">Persetujuan Acara</h1>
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
@endsection

@section('content')
@if($pendingEvents->count() > 0)
<div class="space-y-4">
    @foreach($pendingEvents as $event)
    @php
        $titleLower = strtolower($event->title);
        if ($event->cover_image) {
            $imgUrl = asset('storage/' . $event->cover_image);
        } elseif ($event->activeTemplate() && $event->activeTemplate()->template_image) {
            $imgUrl = asset('storage/' . $event->activeTemplate()->template_image);
        } elseif (str_contains($titleLower, 'nikah') || str_contains($titleLower, 'wedding') || str_contains($titleLower, 'kawin')) {
            $imgUrl = 'https://images.unsplash.com/photo-1519741497674-611481863552?w=500&h=400&fit=crop';
        } elseif (str_contains($titleLower, 'wisuda') || str_contains($titleLower, 'graduation') || str_contains($titleLower, 'kelulusan')) {
            $imgUrl = 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=600&h=400&fit=crop';
        } elseif (str_contains($titleLower, 'ulang') || str_contains($titleLower, 'ultah') || str_contains($titleLower, 'birthday') || str_contains($titleLower, 'sweet')) {
            $imgUrl = 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=400&fit=crop';
        } elseif (str_contains($titleLower, 'seminar') || str_contains($titleLower, 'workshop') || str_contains($titleLower, 'webinar')) {
            $imgUrl = 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=500&h=400&fit=crop';
        } elseif (str_contains($titleLower, 'rapat') || str_contains($titleLower, 'meeting') || str_contains($titleLower, 'konferensi') || str_contains($titleLower, 'conference')) {
            $imgUrl = 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&h=400&fit=crop';
        } else {
            $imgUrl = 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&h=400&fit=crop';
        }
    @endphp
    <div class="rounded-2xl overflow-hidden" style="background:var(--card-bg); border:1px solid var(--border);">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-0">

            {{-- Gambar --}}
            <div class="lg:col-span-1">
                <img src="{{ $imgUrl }}"
                     alt="{{ $event->title }}"
                     class="w-full h-full object-cover min-h-[160px] max-h-[200px]">
            </div>

            {{-- Detail --}}
            <div class="lg:col-span-2 p-6">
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
@endsection