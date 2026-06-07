@extends('layouts.main-layout')

@section('title', $event->title)

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">{{ $event->title }}</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Detail & Manajemen Acara</p>
</div>
<div class="flex items-center gap-2">
    <a href="{{ route('events.edit', $event) }}" class="btn-brand">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
        </svg>
        Ubah Acara
    </a>
    <a href="{{ route('events.index') }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
</div>
@endsection

@section('content')

@php
    $guests      = $event->guests ?? collect();
    $totalGuests = $guests->count();
    $checkedIn   = $guests->where('check_in_status', true)->count();
    $souvenirs   = $guests->where('souvenir_taken', true)->count();
    $rate        = $totalGuests > 0 ? round(($checkedIn / $totalGuests) * 100) : 0;

    $statusMap = [
        'published' => ['label'=>'Aktif',      'class'=>'badge-aktif'],
        'active'    => ['label'=>'Aktif',      'class'=>'badge-aktif'],
        'draft'     => ['label'=>'Draf',       'class'=>'badge-draf'],
        'pending'   => ['label'=>'Menunggu',   'class'=>'badge-menunggu'],
        'completed' => ['label'=>'Selesai',    'class'=>'badge-selesai'],
        'archived'  => ['label'=>'Diarsipkan', 'class'=>'badge-draf'],
        'cancelled' => ['label'=>'Dibatalkan', 'class'=>'badge-dibatalkan'],
    ];
    $sm = $statusMap[$event->status] ?? ['label'=>ucfirst($event->status),'class'=>'badge-draf'];
@endphp

{{-- ── 4 Kartu Statistik ──────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <a href="{{ route('guests.index', ['event_id' => $event->id]) }}"
       class="card card-hover p-5 block">
        <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Total Tamu</p>
        <p class="text-4xl font-bold" style="color:var(--text-main);">{{ number_format($totalGuests) }}</p>
        <p class="text-xs mt-1.5" style="color:var(--text-hint);">tamu terdaftar →</p>
    </a>

    <a href="{{ route('laporan.index') }}"
       class="card card-hover p-5 block">
        <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Sudah Hadir</p>
        <p class="text-4xl font-bold" style="color:var(--text-main);">{{ number_format($checkedIn) }}</p>
        <div class="flex items-center gap-2 mt-1.5">
            <div class="flex-1 rounded-full overflow-hidden" style="background:var(--border); height:4px;">
                <div class="h-full rounded-full" style="width:{{ $rate }}%; background:#10b981;"></div>
            </div>
            <span class="text-xs font-bold" style="color:#10b981;">{{ $rate }}%</span>
        </div>
    </a>

    <div class="card p-5">
        <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Suvenir Diambil</p>
        <p class="text-4xl font-bold" style="color:var(--text-main);">{{ number_format($souvenirs) }}</p>
        <p class="text-xs mt-1.5 font-bold" style="color:#f59e0b;">
            {{ $totalGuests > 0 ? round(($souvenirs/$totalGuests)*100) : 0 }}% dari tamu
        </p>
    </div>

    <div class="card p-5 flex flex-col justify-between"
         style="border-top:4px solid var(--brand);">
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Status</p>
        <div>
            <span class="badge {{ $sm['class'] }}">{{ $sm['label'] }}</span>
            <p class="text-xs mt-2" style="color:var(--text-hint);">
                {{ $event->event_date->translatedFormat('d M Y') }}
            </p>
        </div>
    </div>

</div>

{{-- ── Konten Dua Kolom ────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Kolom Kiri (2/3) --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Info Acara --}}
        <div class="card p-6">
            <div class="flex items-center gap-2 mb-5">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Informasi Acara</h3>
            </div>

            <div class="space-y-4">

                {{-- Pasangan (jika ada) --}}
                @if($event->groom_name || $event->bride_name)
                <div class="p-4 rounded-xl" style="background:var(--brand-light); border:1px solid var(--brand-border);">
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--brand);">Pasangan</p>
                    <div class="flex items-center gap-4">
                        @if($event->groom_name)
                        <div>
                            <p class="text-xs" style="color:var(--text-muted);">Mempelai Pria</p>
                            <p class="font-bold" style="color:var(--text-main);">{{ $event->groom_name }}</p>
                        </div>
                        @endif
                        @if($event->groom_name && $event->bride_name)
                        <div class="font-bold text-xl" style="color:var(--brand);">&amp;</div>
                        @endif
                        @if($event->bride_name)
                        <div>
                            <p class="text-xs" style="color:var(--text-muted);">Mempelai Wanita</p>
                            <p class="font-bold" style="color:var(--text-main);">{{ $event->bride_name }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Tanggal & Waktu --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background:var(--brand-light);">
                            <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Tanggal</p>
                            <p class="font-bold mt-0.5" style="color:var(--text-main);">
                                {{ $event->event_date->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background:var(--brand-light);">
                            <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Waktu</p>
                            <p class="font-bold mt-0.5" style="color:var(--text-main);">
                                {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tempat --}}
                <div style="border-top:1px solid var(--border); padding-top:16px;">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background:var(--brand-light);">
                            <svg class="w-4 h-4" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Tempat</p>
                            <p class="font-bold mt-0.5" style="color:var(--text-main);">{{ $event->venue_name }}</p>
                            <p class="text-sm mt-0.5" style="color:var(--text-muted);">{{ $event->venue_address }}</p>
                            @if($event->google_maps_link)
                            <a href="{{ $event->google_maps_link }}" target="_blank"
                               class="inline-flex items-center gap-1.5 mt-2 text-xs font-bold hover:opacity-70 transition-opacity"
                               style="color:var(--brand);">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                </svg>
                                Buka di Google Maps
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Ekspor Data --}}
        <div class="card p-6">
            <div class="flex items-center gap-2 mb-5">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Ekspor Data</h3>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('export.guest-list', $event) }}"
                   class="btn-outline justify-center text-center text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Daftar Tamu (CSV)
                </a>
                <a href="{{ route('export.guest-list-excel', $event) }}"
                   class="btn-success justify-center text-center text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Daftar Tamu (Excel)
                </a>
                <a href="{{ route('export.checkin-report', $event) }}"
                   class="btn-outline justify-center text-center text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Laporan Kehadiran
                </a>
                <a href="{{ route('export.souvenir-report', $event) }}"
                   class="btn-outline justify-center text-center text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1014.625 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 109.375 7.5H12m0 0H7.875M12 7.5h4.125M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                    Laporan Suvenir
                </a>
                <a href="{{ route('export.comprehensive', $event) }}"
                   class="btn-brand justify-center text-center text-xs col-span-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    Laporan Lengkap (Semua Data)
                </a>
            </div>
        </div>

        {{-- Templat Undangan --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between"
                 style="border-bottom:1px solid var(--border);">
                <div class="flex items-center gap-2">
                    <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                    <h3 class="font-bold text-sm" style="color:var(--text-main);">Templat Undangan</h3>
                </div>
                <a href="{{ route('invitation-templates.create', $event) }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold hover:opacity-70"
                   style="color:var(--brand);">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Templat
                </a>
            </div>

            @if($event->invitationTemplates && $event->invitationTemplates->count() > 0)
            <div>
                @foreach($event->invitationTemplates as $template)
                <div class="row-hover px-6 py-4 flex items-center gap-4 transition-colors"
                     style="border-bottom:1px solid var(--border-subtle);">
                    {{-- Indikator warna aksen --}}
                    <div class="w-10 h-10 rounded-xl flex-shrink-0"
                         style="background:{{ $template->accent_color ?? 'var(--brand-light)' }};
                                border:1px solid var(--border);"></div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm" style="color:var(--text-main);">{{ $template->template_name }}</p>
                        <p class="text-xs mt-0.5 truncate" style="color:var(--text-hint);">
                            {{ Str::limit($template->message ?? '—', 60) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <a href="{{ route('invitation-templates.preview', [$event, $template]) }}"
                           class="action-btn" title="Pratinjau">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>
                        <a href="{{ route('invitation-templates.edit', [$event, $template]) }}"
                           class="action-btn" title="Ubah">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                            </svg>
                        </a>
                        <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Hapus templat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn danger" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3"
                     style="background:var(--brand-light);">
                    <svg class="w-6 h-6" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold mb-1" style="color:var(--text-main);">Belum ada templat undangan</p>
                <p class="text-xs mb-3" style="color:var(--text-hint);">Buat templat untuk mengirim undangan digital ke tamu.</p>
                <a href="{{ route('invitation-templates.create', $event) }}" class="btn-brand text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Templat Pertama
                </a>
            </div>
            @endif
        </div>

    </div>

    {{-- Kolom Kanan (1/3) --}}
    <div class="space-y-5">

        {{-- Gambar Sampul --}}
        @if($event->cover_image)
        <div class="card overflow-hidden">
            <img src="{{ asset('storage/' . $event->cover_image) }}"
                 class="w-full h-48 object-cover"
                 alt="{{ $event->title }}">
        </div>
        @endif

        {{-- Aksi Cepat --}}
        <div class="card p-5">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Aksi Cepat</h3>
            </div>
            <div class="space-y-2">
                <a href="{{ route('guests.index', ['event_id' => $event->id]) }}"
                   class="row-hover flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:var(--brand-light);">
                            <svg class="w-3.5 h-3.5" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold" style="color:var(--text-main);">Kelola Tamu</p>
                            <p class="text-xs" style="color:var(--text-hint);">{{ $totalGuests }} tamu terdaftar</p>
                        </div>
                    </div>
                    <svg class="w-3 h-3" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>

                <a href="{{ route('guests.create', ['event_id' => $event->id]) }}"
                   class="row-hover flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:var(--brand-light);">
                            <svg class="w-3.5 h-3.5" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold" style="color:var(--text-main);">Tambah Tamu</p>
                            <p class="text-xs" style="color:var(--text-hint);">Input manual satu per satu</p>
                        </div>
                    </div>
                    <svg class="w-3 h-3" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>

                <a href="{{ route('guests.import-form') }}"
                   class="row-hover flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:var(--brand-light);">
                            <svg class="w-3.5 h-3.5" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold" style="color:var(--text-main);">Impor Excel/CSV</p>
                            <p class="text-xs" style="color:var(--text-hint);">Upload data tamu massal</p>
                        </div>
                    </div>
                    <svg class="w-3 h-3" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>

                <a href="{{ route('scanners.create', ['event_id' => $event->id]) }}"
                   class="row-hover flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:var(--brand-light);">
                            <svg class="w-3.5 h-3.5" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold" style="color:var(--text-main);">Tambah Petugas</p>
                            <p class="text-xs" style="color:var(--text-hint);">Tugaskan petugas pindai QR</p>
                        </div>
                    </div>
                    <svg class="w-3 h-3" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            </div>
        </div>

    </div>
</div>

@endsection