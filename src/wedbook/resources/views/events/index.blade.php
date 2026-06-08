@extends('layouts.main-layout')

@section('title', 'Acara Saya')

{{-- ── Tajuk ──────────────────────────────────────────────── --}}
@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Acara Saya</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Kelola dan atur semua acara Anda</p>
</div>
<a href="{{ route('events.create') }}" class="btn-brand">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
    </svg>
    Buat Acara
</a>
@endsection

{{-- ── Konten ─────────────────────────────────────────────── --}}
@section('content')

<div class="table-container">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="table-head">
                <th>Judul Acara</th>
                <th>Tanggal</th>
                <th>Tempat</th>
                <th>Tamu</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            @php
                $tv = strtolower($event->type ?? $event->event_type ?? '');
                $eventMeta = [
                    'pernikahan'  => ['bg'=>'var(--c-pernikahan-bg)',  'color'=>'var(--c-pernikahan)'],
                    'wedding'     => ['bg'=>'var(--c-pernikahan-bg)',  'color'=>'var(--c-pernikahan)'],
                    'graduation'  => ['bg'=>'var(--c-graduation-bg)',  'color'=>'var(--c-graduation)'],
                    'wisuda'      => ['bg'=>'var(--c-graduation-bg)',  'color'=>'var(--c-graduation)'],
                    'ulang_tahun' => ['bg'=>'var(--c-ulang-tahun-bg)','color'=>'var(--c-ulang-tahun)'],
                    'birthday'    => ['bg'=>'var(--c-ulang-tahun-bg)','color'=>'var(--c-ulang-tahun)'],
                    'seminar'     => ['bg'=>'var(--c-seminar-bg)',     'color'=>'var(--c-seminar)'],
                    'rapat'       => ['bg'=>'var(--c-rapat-bg)',       'color'=>'var(--c-rapat)'],
                    'meeting'     => ['bg'=>'var(--c-rapat-bg)',       'color'=>'var(--c-rapat)'],
                ];
                $em = $eventMeta[$tv] ?? ['bg'=>'var(--brand-light)','color'=>'var(--brand)'];

                $statusMap = [
                    'published' => ['label'=>'Aktif',      'class'=>'badge-aktif'],
                    'active'    => ['label'=>'Aktif',      'class'=>'badge-aktif'],
                    'draft'     => ['label'=>'Draf',       'class'=>'badge-draf'],
                    'pending'   => ['label'=>'Menunggu',   'class'=>'badge-menunggu'],
                    'completed' => ['label'=>'Selesai',    'class'=>'badge-selesai'],
                    'cancelled' => ['label'=>'Dibatalkan', 'class'=>'badge-dibatalkan'],
                ];
                $sm = $statusMap[$event->status] ?? ['label'=>ucfirst($event->status),'class'=>'badge-draf'];

                $guestCount = $event->guests()->count();
                $checkedIn  = $event->guests()->where('check_in_status', true)->count();
                $rate       = $guestCount > 0 ? round(($checkedIn / $guestCount) * 100) : 0;
            @endphp
            <tr class="table-row">

                {{-- Judul + indikator warna tipe --}}
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-10 rounded-full flex-shrink-0"
                             style="background:{{ $em['color'] }};"></div>
                        <div>
                            <a href="{{ route('events.show', $event) }}"
                               class="font-bold text-sm hover:underline"
                               style="color:var(--brand);">
                                {{ $event->title }}
                            </a>
                            @if($event->groom_name || $event->bride_name)
                            <p class="text-xs mt-0.5" style="color:var(--text-hint);">
                                {{ implode(' & ', array_filter([$event->groom_name, $event->bride_name])) }}
                            </p>
                            @endif
                        </div>
                    </div>
                </td>

                {{-- Tanggal --}}
                <td>
                    <p class="text-sm font-medium" style="color:var(--text-main);">
                        {{ $event->event_date->translatedFormat('d M Y') }}
                    </p>
                    @if($event->event_time)
                    <p class="text-xs mt-0.5" style="color:var(--text-hint);">
                        {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB
                    </p>
                    @endif
                </td>

                {{-- Tempat --}}
                <td>
                    <p class="text-sm" style="color:var(--text-main);">{{ $event->venue_name }}</p>
                    @if($event->venue_address)
                    <p class="text-xs mt-0.5 truncate max-w-[180px]" style="color:var(--text-hint);">
                        {{ $event->venue_address }}
                    </p>
                    @endif
                </td>

                {{-- Statistik tamu --}}
                <td>
                    <p class="text-sm font-bold" style="color:var(--text-main);">
                        {{ number_format($guestCount) }}
                        <span class="font-normal text-xs" style="color:var(--text-hint);">tamu</span>
                    </p>
                    @if($guestCount > 0)
                    <div class="flex items-center gap-1.5 mt-1">
                        <div class="w-16 rounded-full overflow-hidden"
                             style="background:var(--border); height:4px;">
                            <div class="h-full rounded-full"
                                 style="width:{{ $rate }}%; background:#10b981;"></div>
                        </div>
                        <span class="text-[10px]" style="color:var(--text-hint);">
                            {{ $checkedIn }}/{{ $guestCount }}
                        </span>
                    </div>
                    @endif
                </td>

                {{-- Status --}}
                <td>
                    <span class="badge {{ $sm['class'] }}">{{ $sm['label'] }}</span>
                </td>

                {{-- Aksi --}}
                <td>
                    <div class="flex items-center justify-end gap-2">

                        {{-- Lihat Detail --}}
                        <a href="{{ route('events.show', $event) }}"
                           class="action-btn" title="Lihat Detail">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>

                        {{-- Ubah --}}
                        <a href="{{ route('events.edit', $event) }}"
                           class="action-btn" title="Ubah Acara">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                            </svg>
                        </a>

                        {{-- Kelola Tamu --}}
                        <a href="{{ route('guests.index', ['event_id' => $event->id]) }}"
                           class="action-btn" title="Kelola Tamu">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </a>

                        {{-- Hapus --}}
                        <form action="{{ route('events.destroy', $event) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Hapus acara \'{{ addslashes($event->title) }}\'?\nTindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn danger" title="Hapus Acara">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center mb-4"
                             style="background:var(--brand-light);">
                            <svg class="w-8 h-8" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <p class="font-semibold mb-1" style="color:var(--text-main);">Belum ada acara</p>
                        <p class="text-sm mb-4" style="color:var(--text-hint);">Mulai dengan membuat acara pertama Anda.</p>
                        <a href="{{ route('events.create') }}" class="btn-brand">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Buat Acara Pertama
                        </a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($events->hasPages())
<div class="mt-6 flex items-center justify-between">
    <p class="text-sm" style="color:var(--text-hint);">
        Menampilkan {{ $events->firstItem() }}–{{ $events->lastItem() }}
        dari {{ $events->total() }} acara
    </p>
    <div class="flex items-center gap-1">
        @if($events->onFirstPage())
            <span class="page-btn disabled">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </span>
        @else
            <a href="{{ $events->previousPageUrl() }}" class="page-btn">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </a>
        @endif

        @foreach($events->getUrlRange(1, $events->lastPage()) as $page => $url)
            @if($page == $events->currentPage())
                <span class="page-btn active">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
            @endif
        @endforeach

        @if($events->hasMorePages())
            <a href="{{ $events->nextPageUrl() }}" class="page-btn">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </a>
        @else
            <span class="page-btn disabled">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </span>
        @endif
    </div>
</div>
@endif

@endsection